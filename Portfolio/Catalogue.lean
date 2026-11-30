import SQLite
import Lean.Data.Json

/-! Catalogue records and read-only SQLite queries. -/

structure Overview where
  url : String
  title : String
  content : String
  deriving SQLite.Row

structure Project where
  url : String
  short_title : String
  long_title : String
  description : String
  image_url : String
  canonical : Bool
  deriving SQLite.Row

structure Sublink where
  label : String
  url : String
  content : String
  deriving Lean.FromJson

structure LinkGroup where
  title : String
  image_url : String
  links : String
  deriving SQLite.Row

def decode [Lean.FromJson α] (json : String) : IO α :=
  IO.ofExcept ((Lean.Json.parse json).bind Lean.fromJson?)

private def query [SQLite.Row α] (db : SQLite) (sql : String) : IO (List α) := do
  let stmt ← db.prepare sql
  stmt.results.toList

-- All relations get pages. Only the earliest relation for each project enters its menu.
def projects (db : SQLite) (sectionName : String) : IO (List Project) :=
  query db s!"SELECT r.url, p.short_title, p.long_title, p.description, p.image_url,
             r.id = (SELECT MIN(id) FROM relations WHERE page = r.page AND record_id = p.id) AS canonical
           FROM {sectionName} p JOIN relations r ON r.page = '{sectionName}' AND r.record_id = p.id
           ORDER BY p.id DESC, r.id"

structure PortfolioSection where
  overview : Overview
  entries : List Project

def overviews (db : SQLite) : IO (List Overview) :=
  query db "SELECT url, title, content FROM pages WHERE url IN ('accueil','realisations','concours')"

def linkGroups (db : SQLite) : IO (List LinkGroup) :=
  query db "SELECT title, image_url, links FROM liens ORDER BY id"

def findOverview (pages : List Overview) (slug : String) : IO Overview := do
  let some page := pages.find? (·.url == slug) | throw (IO.userError s!"Missing page: {slug}")
  return page

def loadSections (db : SQLite) (pages : List Overview) : IO (List PortfolioSection) :=
  ["realisations", "concours"].mapM fun slug => do
    return ⟨← findOverview pages slug, ← projects db slug⟩
