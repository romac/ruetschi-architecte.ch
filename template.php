<!doctype html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>marc ruetschi architecte epfl - sia<?php print $page->title !== 'home' ? ' : ' . $page->title : ''; ?></title>
    <base href="http://ruetschi-architecte.orb.local/" />

    <meta name="author" content="Romain Ruetschi" />
    <meta name="copyright" content="Copyright, Marc Ruetschi, 2009" />
    <meta name="description" content="Depuis sa fondation en 1986, l’atelier d’architecture a réalisé plus de 30 ouvrages pour des maîtres de l’ouvrage privés et publics." />
    <meta name="keywords" content="marc,ruetschi,architecte,architecture,lausanne,vaud,suisse,atelier,bureau" />
    <meta name="rating" content="General" />
    <meta name="robots" content="all" />

    <link rel="schema.dc" href="http://purl.org/dc/elements/1.1/" />
    <meta name="DC.title" content="Atelier d'architecture fondé en 1986 à Lausanne." />
    <meta name="DC.description" content="Depuis sa fondation en 1986, l’atelier d’architecture a réalisé plus de 30 ouvrages pour des maîtres de l’ouvrage privés et publics." />
    <meta name="DC.creator" content="Romain Ruetschi" />
    <meta name="DC.language" scheme="NISOZ39.50" content="fr" />
    <meta name="DC.format" content="text/html" />

    <meta name="DC.rights" content="Copyright, Marc Ruetschi, 2009" />
    <meta name="DC.subject" content="marc,ruetschi,architecte,architecture,lausanne,vaud,suisse,atelier,bureau" />
    <meta name="DC.Creator" content="Romain Ruetschi" />
    <meta name="DC.publisher" content="Romain Ruetschi" />
    <meta name="DC.date.modified" scheme="W3CDTF" content="2009-07-10" />

    <meta name="geo.placename" content="Avenue du Rond-Point 6, 1006 Lausanne, Switzerland" />
    <meta name="geo.position" content="46.515569;6.627234" />
    <meta name="geo.region" content="CH-Vaud" />
    <meta name="ICBM" content="46.515569, 6.627234" />

<?php

foreach( $page->fbMetas as $name => $content )
{
    print '    <meta property="' . $name . '" content="' . $content . '" />' . "\n";
}

?>

    <link href="/styles.css" rel="stylesheet" type="text/css" charset="utf-8" />
</head>
<body>
    <div id="container">
        <div id="title">
            <h1>marc ruetschi architecte epfl - sia</h1>
        </div>
        <div id="header">
        &nbsp;
        </div>

        <div id="menu">

            <ul>

                <li class="<?php print $menu->a_act; ?>first"><a href="/">accueil</a></li>
                <li class="<?php print $menu->r_act; ?>closed" onmouseover="showMenu( this )" onmouseout="hideMenu( this )">
                    <span>réalisations</span>
                    <ul class="submenu">
                        <li class="sub_first">&nbsp;</li>
                        <li><a class="list" href="/realisations/">Liste des réalisations</a></li>
                        <li class="sub_first">&nbsp;</li>
<?php print $menu->realisations; ?>
                    </ul>
                </li>
                <li class="<?php print $menu->c_act; ?>closed" onmouseover="showMenu( this )" onmouseout="hideMenu( this )">
                    <span>concours</span>
                    <ul class="submenu">
                        <li class="sub_first">&nbsp;</li>
                        <li><a class="list" href="/concours/">Liste des concours</a></li>
                        <li class="sub_first">&nbsp;</li>
<?php print $menu->concours; ?>
                    </ul>
                </li>
                <li <?php print $menu->l_act; ?>><a href="/liens/">liens</a></li>

            </ul>

        </div>

        <div id="content">

            <?php

            print $page->content;

            if( $page->insertFbLike && FALSE )
            {
                $url = urlencode( $_SERVER[ 'SCRIPT_URI' ] );

                print '<fb:like '
                    . 'href="' . $url . '" '
                    . 'layout="button_count" '
                    . 'show_faces="false" '
                    . 'width="450" '
                    . 'action="like" '
                    . 'colorscheme="dark" '
                    . 'id="fbLikeButton" '
                    . '/>'
                    . "\n";
            }

            ?>

        </div>

        <div id="footer">
            <p>
                Marc Ruetschi SA | Av. de l'Eglise-Anglaise 2 | 1006 Lausanne | Tél. +4121/6016090 | Fax. +4121/6016091 |
                <script type="text/javascript">
                // <![CDATA[
                document.write(
                    'znep\056ehrgfpuv\100oyhrjva\056pu'.replace(
                        /[a-zA-Z]/g,
                        function( c )
                        {
                            return String.fromCharCode(
                                ( c <= 'Z' ? 90 : 122 ) >= ( c = c.charCodeAt( 0 ) + 13 ) ? c : c - 26
                            );
                        }
                    )
                );
                // ]]>
                </script>
            </p>
        </div></div>
        <script>
            var initClass = "";

            function showMenu(el) {
                el.className = el.className == "act closed" ? "act open" : "open act";
            }

            function hideMenu(el) {
                el.className = el.className == "act open" ? "act closed" : "closed";
            }
        </script>
</body>
</html>
