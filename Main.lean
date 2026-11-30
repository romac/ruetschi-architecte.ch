import Html
import Lean.Data.Json

open Html
open System (FilePath)

structure Overview where
  url : String
  title : String
  content : String
  deriving Lean.FromJson

structure Project where
  url : String
  short_title : String
  long_title : String
  description : String
  image_url : String
  canonical : Nat
  deriving Lean.FromJson

structure Sublink where
  label : String
  url : String
  content : String
  deriving Lean.FromJson

structure LinkGroup where
  title : String
  image_url : String
  links : String
  deriving Lean.FromJson

def decode [Lean.FromJson α] (json : String) : IO α :=
  IO.ofExcept ((Lean.Json.parse json).bind Lean.fromJson?)

def query [Lean.FromJson α] (sql : String) : IO (List α) := do
  let result ← IO.Process.output { cmd := "sqlite3", args := #[
    "-batch", "-init", "/dev/null", "-readonly", "-json", "data/current.db", sql] }
  if result.exitCode != 0 then throw (IO.userError result.stderr)
  if result.stdout.trimAscii.isEmpty then return []
  decode result.stdout

-- All relations get pages. Only the earliest relation for each project enters its menu.
def projects (sectionName : String) : IO (List Project) :=
  query s!"SELECT r.url, p.short_title, p.long_title, p.description, p.image_url,
             r.id = (SELECT MIN(id) FROM relations WHERE page = r.page AND record_id = p.id) AS canonical
           FROM {sectionName} p JOIN relations r ON r.page = '{sectionName}' AND r.record_id = p.id
           ORDER BY p.id DESC, r.id"

structure PortfolioSection where
  overview : Overview
  entries : List Project

def submenu (s : PortfolioSection) (active : String) : Node .listItem := Id.run do
  let path := "/" ++ s.overview.url ++ "/"
  let spacer := li [" "] {class_ := "sub_first"}
  let items := (s.entries.filter (·.canonical == 1)).map fun project =>
    li [a {href := path ++ project.url ++ "/"} [Node.text project.short_title]]
  let overviewLink := li [a {href := path, class_ := "list"} [Node.text ("Liste des " ++ s.overview.title)]]
  return li [span [Node.text s.overview.title], ul ([spacer, overviewLink, spacer] ++ items) {class_ := "submenu"}]
    {class_ := if active == s.overview.url then some "active" else none}

def layout (sections : List PortfolioSection) (active pageTitle : String) (content : List (Node .flow)) : String := Id.run do
  let siteName := "marc ruetschi architecte epfl - sia"
  let home := li [a {href := "/"} ["accueil"]] {class_ := if active == "accueil" then "active first" else "first"}
  let links := li [a {href := "/liens/"} ["liens"]] {class_ := if active == "liens" then some "active" else none}
  let navigation := ul ([home] ++ sections.map (submenu · active) ++ [links])
  let metadata := fun (name value : String) => meta_ [("name", name), ("content", value)]
  let stats := "https://stats.romac.me/ingress/6c5c1254-8635-4cf5-948d-3fbf3712f63a/"
  return document [
    head [meta_ [("charset", "utf-8")], title (if pageTitle == "home" then siteName else siteName ++ " : " ++ pageTitle),
      base {href := "/"}, metadata "viewport" "width=device-width, initial-scale=1.0",
      metadata "copyright" "Copyright, Marc Ruetschi, 2009",
      metadata "description" "Depuis sa fondation en 1986, l'atelier d'architecture a réalisé plus de 30 ouvrages pour des maîtres de l'ouvrage privés et publics.",
      metadata "keywords" "marc,ruetschi,architecte,architecture,lausanne,vaud,suisse,atelier,bureau",
      metadata "rating" "General", metadata "robots" "all", link {href := "/styles.css", rel := "stylesheet"}],
    body [div [div [h1 [Node.text siteName]] {id := "title"}, div [" "] {id := "header"},
      div [navigation] {id := "menu"}, div content {id := "content"}, div [] {id := "footer"}] {id := "container"},
      script {src := "/menu.js"}, noscript [img {src := stats ++ "pixel.gif", alt := ""}],
      script {src := stats ++ "script.js"} [("defer", "")]]] (lang := "fr")

def linkGroup (group : LinkGroup) : IO (Node .flow) := do
  let links : List Sublink ← decode group.links
  let items := links.map fun item =>
    div [span [Node.text (item.label ++ ":")] {class_ := "link_label"}, " ",
         span [a {href := item.url} [Node.text item.content]] {class_ := "link_link"}] {class_ := "link_link_item"}
  return div [
    div [img {src := "images/" ++ group.image_url, alt := group.title, title := group.title},
         h3 [Node.text group.title]] {class_ := "left_side"},
    div items {class_ := "right_side"}] {class_ := "link_item"}

def writePage (dir : FilePath) (html : String) : IO Unit := do
  IO.FS.createDirAll dir
  IO.FS.writeFile (dir / "index.html") html

def main (args : List String) : IO Unit := do
  let [dest] := args | throw (IO.userError "Usage: portfolio EMPTY_OUTPUT_DIRECTORY")
  let out : FilePath := dest
  IO.FS.createDirAll out
  unless (← out.readDir).isEmpty do throw (IO.userError "Output directory must be empty")
  let pages : List Overview ← query "SELECT url, title, content FROM pages WHERE url IN ('accueil','realisations','concours')"
  let overview := fun slug => do
    let some page := pages.find? (·.url == slug) | throw (IO.userError s!"Missing page: {slug}")
    pure page
  let sections ← ["realisations", "concours"].mapM fun slug => do
    return PortfolioSection.mk (← overview slug) (← projects slug)
  let home ← overview "accueil"
  -- These two catalogue fields contain editorial HTML. Other fields render as escaped text.
  writePage out (layout sections home.url home.title [.unsafeRaw home.content])
  for s in sections do
    let sectionDir := out / s.overview.url
    writePage sectionDir (layout sections s.overview.url s.overview.title [.unsafeRaw s.overview.content])
    for project in s.entries do
      let slug := project.url
      if slug.isEmpty || slug == "." || slug == ".." || slug.contains '/' || slug.contains '\\' then
        throw (IO.userError s!"Invalid project slug: {slug}")
      let dir := sectionDir / slug
      if ← dir.pathExists then throw (IO.userError s!"Duplicate project path: {dir}")
      writePage dir (layout sections s.overview.url (s.overview.title ++ " - " ++ project.short_title)
        [h2 [Node.text project.long_title], img {
          id := "illus", src := "images/" ++ project.image_url, alt := project.long_title, title := project.long_title},
         div [.unsafeRaw project.description] {id := "description"}])
  let groups : List LinkGroup ← query "SELECT title, image_url, links FROM liens ORDER BY id"
  writePage (out / "liens") (layout sections "liens" "liens" (← groups.mapM linkGroup))
  IO.FS.writeFile (out / "404.html") (layout sections "accueil" "Page non trouvée!"
    [h2 ["Page non trouvée!"], p ["La page que vous avez demandée n'existe pas!", br, br,
      a {href := "/"} ["Retour à l'accueil"], "."]])
  let copied ← IO.Process.output {cmd := "cp", args := #["-R", "public/images", "public/styles.css", "public/menu.js", dest]}
  if copied.exitCode != 0 then throw (IO.userError copied.stderr)
