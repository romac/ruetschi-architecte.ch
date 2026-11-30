import Portfolio.Views

open System (FilePath)

def writePage (dir : FilePath) (html : String) : IO Unit := do
  IO.FS.createDirAll dir
  IO.FS.writeFile (dir / "index.html") html

def main (args : List String) : IO Unit := do
  let [dest] := args | throw (IO.userError "Usage: portfolio EMPTY_OUTPUT_DIRECTORY")
  let out : FilePath := dest
  IO.FS.createDirAll out
  unless (← out.readDir).isEmpty do throw (IO.userError "Output directory must be empty")
  let db ← SQLite.openWith "data/current.db" .readonly
  let pages ← overviews db
  let overview := fun slug => do
    let some page := pages.find? (·.url == slug) | throw (IO.userError s!"Missing page: {slug}")
    pure page
  let sections ← ["realisations", "concours"].mapM fun slug => do
    return PortfolioSection.mk (← overview slug) (← projects db slug)
  let home ← overview "accueil"
  writePage out (layout sections home.url home.title (overviewContent home))
  for s in sections do
    let sectionDir := out / s.overview.url
    writePage sectionDir (layout sections s.overview.url s.overview.title (overviewContent s.overview))
    for project in s.entries do
      let slug := project.url
      if slug.isEmpty || slug == "." || slug == ".." || slug.contains '/' || slug.contains '\\' then
        throw (IO.userError s!"Invalid project slug: {slug}")
      let dir := sectionDir / slug
      if ← dir.pathExists then throw (IO.userError s!"Duplicate project path: {dir}")
      writePage dir (layout sections s.overview.url (s.overview.title ++ " - " ++ project.short_title)
        (projectContent project))
  let groups ← linkGroups db
  writePage (out / "liens") (layout sections "liens" "liens" (← groups.mapM linkGroup))
  IO.FS.writeFile (out / "404.html") (layout sections "accueil" "Page non trouvée!"
    notFoundContent)
  let copied ← IO.Process.output {cmd := "cp", args := #["-R", "public/images", "public/styles.css", "public/menu.js", dest]}
  if copied.exitCode != 0 then throw (IO.userError copied.stderr)
