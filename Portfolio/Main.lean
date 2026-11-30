import Portfolio.Views

open System (FilePath)

def writePage (dir : FilePath) (html : String) : IO Unit := do
  IO.FS.createDirAll dir
  IO.FS.writeFile (dir / "index.html") html

private def outputDirectory (args : List String) : IO FilePath := do
  let [dest] := args | throw (IO.userError "Usage: portfolio EMPTY_OUTPUT_DIRECTORY")
  let out : FilePath := dest
  IO.FS.createDirAll out
  unless (← out.readDir).isEmpty do throw (IO.userError "Output directory must be empty")
  return out

private def writeOverview (dir : FilePath) (sections : List PortfolioSection) (page : Overview) : IO Unit :=
  writePage dir (layout sections page.url page.title (overviewContent page))

private def writeProject (sectionDir : FilePath) (sections : List PortfolioSection)
    (overview : Overview) (project : Project) : IO Unit := do
  let slug := project.url
  if slug.isEmpty || slug == "." || slug == ".." || slug.contains '/' || slug.contains '\\' then
    throw (IO.userError s!"Invalid project slug: {slug}")
  let dir := sectionDir / slug
  if ← dir.pathExists then throw (IO.userError s!"Duplicate project path: {dir}")
  let title := overview.title ++ " - " ++ project.short_title
  writePage dir (layout sections overview.url title (projectContent project))

private def writeSection (out : FilePath) (sections : List PortfolioSection) (s : PortfolioSection) : IO Unit := do
  let dir := out / s.overview.url
  writeOverview dir sections s.overview
  for project in s.entries do
    writeProject dir sections s.overview project

private def writeSite (out : FilePath) (db : SQLite) : IO Unit := do
  let pages ← overviews db
  let sections ← loadSections db pages
  writeOverview out sections (← findOverview pages "accueil")
  for s in sections do
    writeSection out sections s
  let groups ← linkGroups db
  writePage (out / "liens") (layout sections "liens" "liens" (← groups.mapM linkGroup))
  IO.FS.writeFile (out / "404.html") (layout sections "accueil" "Page non trouvée!" notFoundContent)

private def copyAssets (out : FilePath) : IO Unit := do
  let copied ← IO.Process.output {cmd := "cp", args := #["-R", "public/images", "public/styles.css", "public/menu.js", out.toString]}
  if copied.exitCode != 0 then throw (IO.userError copied.stderr)

def main (args : List String) : IO Unit := do
  let out ← outputDirectory args
  let db ← SQLite.openWith "data/current.db" .readonly
  writeSite out db
  copyAssets out
