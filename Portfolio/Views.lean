import Lean.Data.Html
import Portfolio.Catalogue

/-! Shared layout, navigation, and page content. -/

open Lean (Html)

private def activeClass (isActive : Bool) : Option (String × String) :=
  if isActive then some ("class", "active") else none

def submenu (s : PortfolioSection) (active : String) : Html :=
  let path := "/" ++ s.overview.url ++ "/"
  let spacer := html%{<li class="sub_first">&nbsp;</li>}
  let items := (s.entries.filter (·.canonical)).map fun project =>
    html%{<li><a href={path ++ project.url ++ "/"}>{project.short_title}</a></li>}
  html%{<li {... activeClass (active == s.overview.url)}>
    <span>{s.overview.title}</span>
    <ul class="submenu">
      {spacer}
      <li><a href={path} class="list">Liste des {s.overview.title}</a></li>
      {spacer}{items}
    </ul>
  </li>}

private def siteName := "marc ruetschi architecte epfl - sia"

private def navigation (sections : List PortfolioSection) (active : String) : Html :=
  let homeClass := if active == "accueil" then "active first" else "first"
  html%{<ul>
    <li class={homeClass}><a href="/">accueil</a></li>
    {sections.map (submenu · active)}
    <li {... activeClass (active == "liens")}><a href="/liens/">liens</a></li>
  </ul>}

private def pageHead (pageTitle : String) : Html :=
  let fullTitle := if pageTitle == "home" then siteName else siteName ++ " : " ++ pageTitle
  html%{<head>
    <meta charset="utf-8"/>
    <title>{fullTitle}</title>
    <base href="/"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="copyright" content="Copyright, Marc Ruetschi, 2009"/>
    <meta name="description" content="Depuis sa fondation en 1986, l'atelier d'architecture a réalisé plus de 30 ouvrages pour des maîtres de l'ouvrage privés et publics."/>
    <meta name="keywords" content="marc,ruetschi,architecte,architecture,lausanne,vaud,suisse,atelier,bureau"/>
    <meta name="rating" content="General"/>
    <meta name="robots" content="all"/>
    <link rel="stylesheet" href="/styles.css"/>
  </head>}

private def pageBody (menu content : Html) : Html :=
  let stats := "https://stats.romac.me/ingress/6c5c1254-8635-4cf5-948d-3fbf3712f63a/"
  html%{<body>
    <div id="container">
      <div id="title"><h1>{siteName}</h1></div>
      <div id="header">&nbsp;</div>
      <div id="menu">{menu}</div>
      <div id="content">{content}</div>
      <div id="footer"></div>
    </div>
    <script src="/menu.js"></script>
    <noscript><img src={stats ++ "pixel.gif"} alt=""/></noscript>
    <script src={stats ++ "script.js"} defer></script>
  </body>}

def layout (sections : List PortfolioSection) (active pageTitle : String) (content : Html) : String :=
  let page := html%{<html lang="fr">{pageHead pageTitle}{pageBody (navigation sections active) content}</html>}
  "<!DOCTYPE html>" ++ page.render

def linkGroup (group : LinkGroup) : IO Html := do
  let links : List Sublink ← decode group.links
  let items := links.map fun item => html%{<div class="link_link_item">
    <span class="link_label">{item.label}:</span> <span class="link_link"><a href={item.url}>{item.content}</a></span>
  </div>}
  return html%{<div class="link_item">
    <div class="left_side">
      <img src={"images/" ++ group.image_url} alt={group.title} title={group.title}/>
      <h3>{group.title}</h3>
    </div>
    <div class="right_side">{items}</div>
  </div>}

-- Overview bodies and project descriptions contain trusted editorial HTML.
def overviewContent (page : Overview) : Html :=
  .raw page.content

def projectContent (project : Project) : Html :=
  html%{<h2>{project.long_title}</h2>
    <img src={"images/" ++ project.image_url} alt={project.long_title} id="illus" title={project.long_title}/>
    <div id="description">{Html.raw project.description}</div>}

def notFoundContent : Html :=
  html%{<h2>Page non trouvée!</h2>
    <p>La page que vous avez demandée n'existe pas!<br/><br/><a href="/">Retour à l'accueil</a>.</p>}
