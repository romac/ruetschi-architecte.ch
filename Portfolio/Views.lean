import Html
import Portfolio.Catalogue

/-! Shared layout, navigation, and page content. -/

open Html

def submenu (s : PortfolioSection) (active : String) : Node .listItem := Id.run do
  let path := "/" ++ s.overview.url ++ "/"
  let spacer := li [" "] {class_ := "sub_first"}
  let items := (s.entries.filter (·.canonical)).map fun project =>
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

-- Overview bodies and project descriptions contain trusted editorial HTML.
def overviewContent (page : Overview) : List (Node .flow) :=
  [.unsafeRaw page.content]

def projectContent (project : Project) : List (Node .flow) :=
  [h2 [Node.text project.long_title], img {
     id := "illus", src := "images/" ++ project.image_url, alt := project.long_title, title := project.long_title},
    div [.unsafeRaw project.description] {id := "description"}]

def notFoundContent : List (Node .flow) :=
  [h2 ["Page non trouvée!"], p ["La page que vous avez demandée n'existe pas!", br, br,
    a {href := "/"} ["Retour à l'accueil"], "."]]
