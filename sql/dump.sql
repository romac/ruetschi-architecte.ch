DROP TABLE IF EXISTS `CONCOURS`;
CREATE TABLE `CONCOURS` (
  `id_concours` int(11) NOT NULL auto_increment,
  `short_title` varchar(40) NOT NULL,
  `long_title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(100) NOT NULL,
  PRIMARY KEY  (`id_concours`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '4', 'Bâtiment administratif à Orbe', '2eme prix - Batiment administratif et commercial a Orbe 1991', 'Programme : Construction au centre de la Ville historique d’un bâtiment administratif communal, d’une surface commerciale de 500 m2 et d’un parking d’une centaine de places.<br />\nProjet : Le projet se caractérise par une composition qui reconnaît en les interprétant certains éléments formels de la ville. L’organisation des locaux administratifs se fait autour d’un espace central éclairé zénithalement.', 'bat_adm_orbe.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '6', 'Centre paroissial de Montreux', '1er prix - centre paroissial de montreux 1993', 'Programme : Construction d’un centre paroissial en relation avec la cure et l’église St-Vincent.<br />\nProjet : Le bâtiment s’intègre à la forte pente et à la topographie en terrasse du lieu. Il reprend les trois niveaux existants avec le parking au rez, les espaces publics au premier étage et les salles de réunion en haut. Tous les espaces bénéficient d’un prolongement extérieur avec vue sur le lac.', 'centre_paroissial.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '9', 'Salle de gym à Lausanne', 'Salle de gymnastique du college de beaulieu a Lausanne 2002', 'Programme : Salle gymnastique du gymnase de Beaulieu, en replacement de la salle existante.<br />\nProjet : Les vestiaires et les locaux annexes sont distribués sur 3 niveaux par un espace de circulation qui les mets en relation avec la salle. La salle de gymnastique s’ouvre largement sur le terrain de sport. Les lames en bois dans la partie supérieures des façades filtre la lumière. Deux ouvertures le long de la rue donne une vision sur les activités du lieu.', 'salle_gym_beaulieu.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '3', 'Gare CFF de Morges', '1er prix - Gare CFF de Morges 1990', 'Programme : Reconstruction de la gare avec halle à marchandises et P+R . A la place des dépôts existants, construction de logements et bureaux.<br />\nProjet : Le bâtiment de la gare et son prolongement Est destiné à des bureaux est implanté parallèlement aux voies et constituent la limite Nord de la Ville. Le quartier de logements complète la maille urbaine. La cour à marchandises articule ces deux géométries.', 'gare_de_morges.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '1', 'Hôtel de ville de Montreux', '1er prix - hotel de ville de montreux 1989', 'Programme : Construction pour les services communaux, la salle du conseil communal, la bibliothèque et le centre paroissial.<br />\nProjet : Les deux bâtiments s’inscrivent dans la maille urbaine et prolongent le front construit de l’av. des Alpes. Les bureaux de l’administration sont regroupés dans les corps de bâtiments périphériques, alors que la salle du conseil et la bibliothèque occupent l’hémicycle implanté dans la cour. Le centre paroissial est intégré dans le bâtiment de tête.', 'hotel_de_ville_montreux.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '7', 'Ecole à Morges', 'Ecole secondaire et professionnelle à marcelin-sur-morges 1995', 'Programme : Regroupement à Marcelin, en complément de l’école d’agriculture, d’un gymnase et d’une école professionnelle.<br />\nProjet : Le projet s’implante au Sud du site, à la rupture de la pente. Il se compose de cinq bâtiments disposés en peigne et reliés par une colonne vertébrale de circulations. Le décalage des volumes crée des espaces extérieurs diversifiés.', 'ecole_marcelin_morges.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '5', 'Couverture des voies CFF', 'achat - Couverture des voies CFF a Geneve 1992', 'Programme : Couverture des voies CFF dans le quartier de St Jean et équipements publics comme territoire de soudure et de rencontre des quartiers avoisinants<br />\nProjet : une série de volumes de deux étages, disposés le long d’une promenade couverte rythme le site sur sa longueur. Les pavillons au rez s’inscrivent dans le dessin de forme libre du parc. Les équipements publics (marché, bibliothèque, terrains de sport) reconnaissent les points stratégiques du site.', 'couv_voies_cff_ge.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '11', 'Ecole à Chermignon', 'Ecole garderie Salle polyvalente a Chermignon 2005', 'Programme : Grande Salle combinée avec une salle gymnastique, garderie, école primaire.<br />\nProjet : De par leur implantation contre le terrain, les volumes de la Grande Salle et de l’école dégage une esplanade triangulaire qui s’ouvre sur la vallée. La garderie située du côté aval marque l’entrée du complexe. Les circulations et les vestiaires de l’école sont éclairés par des lanterneaux généreux. Ce projet est prévu pour être réalisé par étapes.', 'chermignon.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '2', 'Relais autoroutier de Bursins', '4eme prix - Relais autoroutier de Bursins 1989', 'Programme : Reconstruction du relais de Bursins par l’édification de chaque côté de l’autoroute d’un restaurant, d’une station service et d’une aire de repos.<br />\nProjet :Le projet se caractérise par deux bâtiments à la volumétrie différentes, implantés au plus près de l’autoroute pour renforcer l’appel aux automobilistes. La passerelle, signe fort du relais, relie à la fois les deux bâtiments et constitue une liaison piétonnière à l’échelle de la région. ', 'relais_autoroutier_bursins.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '8', 'Ecole à Pully', 'tour final - ecole garderie et salle de sports a pully 1998', 'Programme : Construction d’une école primaire et enfantine, de terrains de sports et d’un parking public.<br />\nProjet : L’école est située en amont du site. Le volume des classes primaire est parallèle à la pente et celui classes enfantines délimite le préau à l’ouest. Le programme sportif se situe sur l’esplanade, au dessus de parking. En association avec Giovanolli-Mozer.', 'ecole_pully.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '10', 'Centre de création scénique', '1er prix - centre de creation scenique a villars-sur-glâne 2002', 'Programme : Dans un site en pleine urbanisation, construction d’un centre de création scénique, de logements, de bureaux et de commerces.\n<br />Projet : Le centre de création constitue le point final du parc de verdure en provenance de Fribourg. Les salles de spectacle du centre de création sont situées au centre du bâtiment. Les services au public sont regroupés près de l’entrée alors que les locaux de préparation des spectacles s’organisent à l’opposé.', 'nuithonie.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '12', 'Résidence pour handicapés', 'Résidence Plein Soleil pour handicapés à Lausanne 2006', 'Programme: Reconstruction du centre d\'accueil pour handicapés, comprenant les chambres, locaux de soins, de séjours et d\'animation. La reconstruction doit prendre en compte l\'exploitation continue dans le bâtiment existant.\nProjet: Le socle sur deux étages accueille le programme communautaire alors que les trois bâtiments posés sur la toiture paysagère sont destinés aux groupes de logement.', 'plein-soleil.jpg' );

INSERT INTO `CONCOURS` (`id_concours`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '15', 'Déchetterie à St-Prex', '4 ème prix - Locaux de voirie et déchetterie à St-Prex 2007', '<strong>Programme : </strong>Construction de locaux pour la voirie et d’une déchetterie et de locaux de dépôts pour les sociétés locales.<br /><br />\n<strong>Projet : </strong>Les locaux de la voirie s’organise au rez, en relation avec une cour destinée exclusivement à ce service. La déchetterie est située sur l’arrière du bâtiment avec un accès et une circulation en site propre.\n', 'dechetterie_st-prex.jpg' );



DROP TABLE IF EXISTS `LIENS`;
CREATE TABLE `LIENS` (
  `id_lien` int(11) NOT NULL auto_increment,
  `title` varchar(50) NOT NULL,
  `links` text NOT NULL,
  `image_url` varchar(100) NOT NULL,
  PRIMARY KEY  (`id_lien`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8

INSERT INTO `LIENS` (`id_lien`, `title`, `links`, `image_url` )
VALUES ( '1', 'ESPACE NUITHONIE A VILLARS-SUR-GLANE', '<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\" ?>\n<links>\n	<link>\n		<label>Site de l\'Espace Nuithonie</label>\n		<url>http://www.nuithonie.ch/</url>\n		<content>Nuithonie.ch</content>\n	</link>\n	<link>\n		<label>Film d\'animation en 3D</label>\n		<url>http://www.architron.ch/animations/ccsc/ccsc.html</url>\n		<content>Architron.ch</content>\n	</link>\n	<link>\n		<label>Plaquette Espace Nuithonie (PDF, 200Ko)</label>\n		<url>http://www.villars-sur-glane.ch/loisirs/Nuithonie.pdf</url>\n		<content>Villars-sur-Glane.ch</content>\n	</link>\n</links>', 'thumbs/thumb_nuithonie.jpg' );

INSERT INTO `LIENS` (`id_lien`, `title`, `links`, `image_url` )
VALUES ( '2', 'STATION RER DE SECHERON A GENEVE', '<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\" ?>\n<links>\n	<link>\n		<label>Site du RER Genevois</label>\n		<url>http://www.ceva.ch/</url>\n		<content>CEVA.ch</content>\n	</link>\n</links>', 'thumbs/thumb_rer.jpg' );

INSERT INTO `LIENS` (`id_lien`, `title`, `links`, `image_url` )
VALUES ( '3', 'EMS HOME SALEM A ST-LEGIER', '<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\" ?>\n<links>\n	<link>\n		<label>Site de la Fondation Eben-Hezer</label>\n		<url>http://www.eben-hezer.ch/clients/eben_hezer/web/WebSite.nsf/($Structure)/918E93A556E544B3C1256DAC002C4553?OpenDocument&amp;amp;Query=(FIELD+Niv01=Home+Salem)</url>\n		<content>Eben-Hezer.ch</content>\n	</link>\n</links>', 'thumbs/thumb_eben_hezer.jpg' );



DROP TABLE IF EXISTS `PAGES`;
CREATE TABLE `PAGES` (
  `id_page` int(11) NOT NULL auto_increment,
  `title` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `url` varchar(100) NOT NULL,
  PRIMARY KEY  (`id_page`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8

INSERT INTO `PAGES` (`id_page`, `title`, `content`, `url` )
VALUES ( '1', 'lausanne', '<table id=\"presentation\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\n     <tbody><tr>\n       <td width=\"8%\">&nbsp;</td>\n       <td width=\"46%\">&nbsp;</td>\n       <td width=\"46%\">&nbsp;</td>\n     </tr>\n     <tr>\n       <td>&nbsp;</td>\n\n       <td>&nbsp;</td>\n       <td>&nbsp;</td>\n     </tr>\n     <tr>\n       <td>&nbsp;</td>\n       <td><img src=\"images/portrait.jpg\" alt=\"Portrait de Marc Ruetschi\" height=\"111\" width=\"76\"></td>\n       <td rowspan=\"10\">\n	   <p>Depuis sa fondation en 1986, l’atelier d’architecture a réalisé plus de 30 ouvrages pour des maîtres de l’ouvrage privés et publics tel que les CFF, l’Etat de Vaud et l’Etat de Genève, diverses communes, la fondation Eben Hezer, Swiss Life,…</p>\n\n	   <p>Le bureau est notamment actifs dans les domaines des bâtiments publics et à vocation culturelle, des bâtiments liés aux infrastructures de transports, des établissements médicaux sociaux, des maisons individuelles et des aménagements de bureaux. <br><br>\n	     La transformation de bâtiments historiques et la rénovation d’immeubles constituent un autre centre d’intérêt du bureau. &nbsp;<br>\n	     Notre pratique du concours d’architecture nous a également donné l’occasion d’élaborer des projets d’établissements scolaires et de logements collectifs.</p>\n	</td>\n     </tr>\n     <tr>\n       <td>&nbsp;</td>\n\n       <td>&nbsp;</td>\n      </tr>\n     <tr>\n       <td>1957</td>\n       <td>Naissance à Zürich.</td>\n      </tr>\n     <tr>\n       <td>1977-82</td>\n\n       <td>Etudes à l’EPFL en section Architecture. Stage chez Metron à Brugg. </td>\n      </tr>\n     <tr>\n       <td>1983</td>\n       <td>Diplôme d’architecte EPFL. </td>\n      </tr>\n     <tr>\n\n       <td>1983-86</td>\n       <td>Collaborateur chez P. Mestelan et B. Gachet à Lausanne. </td>\n      </tr>\n     <tr>\n       <td>1986</td>\n       <td>Ouverture d’un atelier d\'architecture à Lausanne. </td>\n      </tr>\n\n     <tr>\n       <td>1989-90</td>\n       <td>Assistant du Professeur Aubry à l\'EPFL. </td>\n      </tr>\n	 <tr>\n       <td valign=\"top\">1992-99</td>\n       <td valign=\"top\">Membre du comité du groupe des architectes de la SIA vaudoise,<br>\n\n        Membre du comité de la Distinction Vaudoise d\'Architecture IV.<br>\n        Participation à des jurys de concours.</td>\n      </tr>\n   </tbody></table>', 'accueil' );

INSERT INTO `PAGES` (`id_page`, `title`, `content`, `url` )
VALUES ( '2', 'réalisations', '<h2>LISTE DES PRINCIPALES REALISATIONS</h2>\n<p>\n	<strong>Six immeubles de logements</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Rénovation de 115 appartements<br />\n	1988 - 1996&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateurs : E Perozzo, A Mozer&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: Sulzer\n</p>\n<br />\n<p>\n	<strong>Maison à Berolle</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Transformation<br />\n	1990 /&nbsp;&nbsp;Collaborateur : E Perozzo&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: P Von Siebental\n</p>\n<br />\n<p>\n	<strong>Maison vigneronne à Bugnaux</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Transformation<br />\n	1990&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateur : E Perozzo&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: B et D Naef\n</p>\n<br />\n<p>\n	<strong>Maison individuelle à Lutry</strong><br />\n	1993&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateurs : E Perozzo, C Jan, A Mozer&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: C Jan\n</p>\n<br />\n<p>\n	<strong>Appartement à Lausanne</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Transformation<br />\n	1993&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateur : E Perozzo,&nbsp;&nbsp;Maître de l\'Ouvrage: L Moreillon\n</p>\n<br />\n<p>\n	<strong>Cure de Montreux</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Transformation<br />\n	1994&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateurs : J Ceralli, E Perozzo&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: Etat de vaud\n</p>\n<br />\n<p>\n	<strong>Maison à Tannay</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Agrandissement<br />\n	1994&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateurs : E Perozzo, P Laplace&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: C Bertoncini\n</p>\n<br />\n<p>\n	<strong>Marquises photovoltaïques de la gare de Morges</strong><br />\n	1994&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateur : A Mozer&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: CFF\n</p>\n<br />\n<p>\n	<strong>Maison individuelle à Nyon</strong><br />\n	1995&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateur : E Perozzo&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: G Ruey\n</p>\n<br />\n<p>\n	<strong>Annexe à Lutry</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Transformation<br />\n	1995&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateurs : C Jan et E Perozzo&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: SI la Flore\n</p>\n<br />\n<p>\n	<strong>Gare CFF de Morges</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Agrandissement et restructuration<br />\n	1995 - 1997&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateurs : P Laplace, E Perozzo, J Ceralli&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: CFF\n</p>\n<br />\n<p>\n	<strong>Maisons jumelles à Tannay</strong><br />\n	1996&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateur : E Perozzo&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: Laporte - Onkelinx\n</p>\n<br />\n<p>\n	<strong>Piscine extérieure à Genève</strong><br />\n	1998&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateur : E Perozzo&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: P Schifferli\n</p>\n<br />\n<p>\n	<strong>EMS Home Salem à St-Légier</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Surélévation et transformation<br />\n	1999 - 2002&nbsp;&nbsp;/&nbsp;&nbsp;En association&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: Eben Hezer\n</p>\n<br />\n<p>\n	<strong>Immeuble de bureaux à Lausanne</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Réaménagement et transformation<br />\n	1999 - 2003&nbsp;&nbsp;/ Collaborateur : E Perozzo&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: Swiss Life\n</p>\n<br />\n<p>\n	<strong>Maison à Lausanne</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Transformation<br />\n	2000&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateur : E Perozzo&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: G et E Gautier\n</p>\n<br />\n<p>\n	<strong>Immeuble historique à Lausanne</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Transformation<br />\n	2000 - 2004&nbsp;&nbsp;/&nbsp;&nbsp;En association avec Giovanoli-Mozer&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: Ville Lausanne\n</p>\n<br />\n<p>\n	<strong>Chalet à Chandolin</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Agrandissement<br />\n	2001&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateur : E Perozzo&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: B et D Naef\n</p>\n<br />\n<p>\n	<strong>Toiture de la bibliothèque de l\'EPFL</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Réfection<br />\n	2003&nbsp;&nbsp; / Collaborateur : J Ceralli&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: EPFL\n</p>\n<br />\n<p>\n	<strong>Station RER de Sécheron à Genève</strong>&nbsp;&nbsp;/&nbsp;&nbsp; Exécution<br />\n	2003&nbsp;&nbsp;- 2005&nbsp;&nbsp;/&nbsp;&nbsp;En association avec Giovanoli-Mozer&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: Etat de Genève/CFF\n</p>\n<br />\n<p>\n	<strong>Centre de création scénique de la région fribourgoise à Villars-sur-Glâne.</strong><br />\n	2003&nbsp;&nbsp;-&nbsp;&nbsp;2005&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateurs : E Perozzo, J Ceralli, P Tshiam / Maître de l\'Ouvrage: Commune de Villars/Glâne\n</p>\n<br />\n<p>\n	<strong>Six bâtiments de logements pour handicapés à St Légier</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Transformation<br />\n	En cours /&nbsp;&nbsp;En association avec AARC&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: Eben-Hezer\n</p>\n<br />\n<p>\n	<strong>Ecole professionnelle de Vevey</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Restructuration et extension<br />\n	En cours&nbsp;&nbsp;/&nbsp;&nbsp;En association avec A Porta&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: Etat de Vaud\n</p>\n<br />\n<p>\n	<strong>Ecole de Tolochenaz</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Rénovation<br />\n	En cours&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: Commune de Tolochenaz\n</p>\n<br />\n<p>\n	<strong>Transformation de bureaux en logements à Lausanne</strong>&nbsp;&nbsp;/&nbsp;&nbsp;Transformation<br />\n	En cours&nbsp;&nbsp;/&nbsp;&nbsp;Maître de l\'Ouvrage: Gérances Associées Giroud&nbsp;&nbsp;/&nbsp;&nbsp;Collaborateur: F Schmid\n</p>', 'realisations' );

INSERT INTO `PAGES` (`id_page`, `title`, `content`, `url` )
VALUES ( '3', 'concours', '·<h2>LISTE DES PRINCIPAUX CONCOURS</h2>\n<table>\n	<tr>\n		<td>1er prix</td>\n		<td>Hôtel de Ville de Montreux / 1989</td>\n	</tr>\n	<tr>\n		<td>1er prix</td>\n		<td>Nouvelle Gare CFF de Morges / 1990</td>\n	</tr>\n	<tr>\n		<td>1er prix</td>\n		<td>Centre paroissial de Montreux / 1993</td>\n	</tr>\n	<tr>\n		<td>1er prix</td>\n		<td>Restructuration d\'un immeuble historique à Lausanne, en association avec Giovanoli-Mozer / 1999</td>\n	</tr>\n	<tr>\n		<td>1er prix</td>\n		<td>Centre de création scénique à Villars-sur-Glâne / 2002</td>\n	</tr>\n	<tr>\n		<td>1er rang</td>\n		<td>Candidature pour l\'exécution de la halte RER à Genève, en association avec Giovanoli-Mozer / 2003</td>\n	</tr>\n	<tr>\n		<td>1er rang</td>\n		<td>Candidature pour la transformation de logements pour handicapés à St-Légier, en association avec AARC / 2004</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>&nbsp;</td>\n	</tr>\n	<tr>\n		<td>2ème prix</td>\n		<td>Bâtiment communal à Orbe / 1991</td>\n	</tr>\n	<tr>\n		<td>2ème rang</td>\n		<td>Candidature pour la transformation de la Grande Salle de Bussigny, en association avec A Porta / 2002</td>\n	</tr>\n	<tr>\n		<td>2ème rang</td>\n		<td>Candidature pour la transformation d\'un EMS à Château d\'Oex, en association avec AARC / 2003</td>\n	</tr>\n	<tr>\n		<td>2ème rang</td>\n		<td>Candidature pour la transformation du Centre d\'Exploitation des CFF à Lausanne / 2006</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>&nbsp;</td>\n	</tr>\n	<tr>\n		<td>3ème prix</td>\n		<td>Bâtiment administratif à Morges / 1992</td>\n	</tr>\n	<tr>\n		<td>3ème rang</td>\n		<td>Candidature pour le convert de la rampe nord de la Gare CFF à Neuchâtel / 2003</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>&nbsp;</td>\n	</tr>\n	<tr>\n		<td>4ème prix</td>\n		<td>Relais autoroutier de Bursins / 1989</td>\n	</tr>\n	<tr>\n		<td>4ème prix</td>\n		<td>Locaux de voirie et déchetterie à St-Prex / 2007</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>&nbsp;</td>\n	</tr>\n	<tr>\n		<td>Achat</td>\n		<td>Couverture des voies CFF à Genève / 1992</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>&nbsp;</td>\n	</tr>\n	<tr>\n		<td>Tour final</td>\n		<td>Ecole, garderie et salle de sports à Pully, en association avec Giovanoli-Mozer / 1998</td>\n	</tr>\n	<tr>\n		<td>Tour final</td>\n		<td>Transformation d\'un bâtiment historique à Epesse / 2001</td>\n	</tr>\n	<tr>\n		<td>Tour final</td>\n		<td>Transformation de la maison de commune à Etagnières, en association avec AARC / 2004</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>&nbsp;</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Collège de Coppet / 1987</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Nouvel Hôpital de Montreux / 1988</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Bâtiment de Police de Sûreté à Lausanne / 1992</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Ecole secondaire et professionnelle à Marcellin / 1995</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Bâtiment communal et de logements à St-Sulpice / 1996</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Agrandissement d\'une école primaire à Fribourg, en association avec Giovanoli-Mozer / 1999</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Ecole secondaire à Gland / 2001</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Salle de gymnastique à Lausanne / 2002</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Extension du Collège du Martinet à Rolle / 2002</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Ecole, garderie, salle polyvalente à Chermignon / 2005</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Huit logements au standard Minergie-P à Vaux-sur-Morges / 2006</td>\n	</tr>\n	<tr>\n		<td>&nbsp;</td>\n		<td>Centre pour handicapés à Lausanne / 2006</td>\n	</tr>\n	<tr>\n		<td>\n			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\n			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\n		</td>\n		<td>&nbsp;</td>\n	</tr>\n</table>', 'concours' );

INSERT INTO `PAGES` (`id_page`, `title`, `content`, `url` )
VALUES ( '4', 'liens', '', 'liens' );



DROP TABLE IF EXISTS `REALISATIONS`;
CREATE TABLE `REALISATIONS` (
  `id_realisations` int(11) NOT NULL auto_increment,
  `short_title` varchar(40) NOT NULL,
  `long_title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(100) NOT NULL,
  PRIMARY KEY  (`id_realisations`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '13', 'Espace Nuithonie', 'CENTRE DE CREATION SCENIQUE ESPACE NUITHONIE A VILLARS-SUR-GLANE (FR) 2003-2005', 'L’espace Nuithonie est une grande « maison » polyvalente et conviviale. Il se compose de la salle Mummenschanz, vestige d’expo 02 et d’un bâtiment nouveau. Ce dernier abrite les salles de spectacle, de répétition, d’exposition, de création de décors de même que l’administration et les loges. Le foyer accueille un bar et un restaurant d’une centaine de places.', 'nuithonie2.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '12', 'Station RER à Genève', 'STATION RER DE SECHERON A GENEVE PRESTATIONS D\'EXECUTION 2003-2005', 'La difficulté majeure de ce chantier provient de la grande étroitesse du site pris entre les voies CFF et les voies de dépôts des trains. Cette situation délicate a nécessité une coordination et une anticipation rigoureuse des mesures de sécurité et d’exploitation permettant l’avancement des travaux en parallèle à la circulation ferroviaire. Le montage de la couverture s’est faite majoritairement de nuit. Projet conçu par l’atelier 3BM3 de Genève. En association avec Giovanoli-Mozer.\n', 'rer.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '11', 'Maison historique à Lausanne', 'IMMEUBLE HISTORIQUE PLACE DE LA PALUD A LAUSANNE TRANSFORMATION 2000-2004', 'La volonté de densifier l’habitat au centre ville est à l’origine de la réhabilitation de ce bâtiment historique. Le projet a porté sur la rénovation des 4 logements existants du côté de la Palud ainsi que la transformation des combles en logement. Le bâtiment arrière distribué par des coursives a permis la création de 3 lofts qui s’ouvrent sur des cours intérieures. En association avec Giovanolli-Mozer.', 'palud.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '10', 'EMS à St-Légier', 'EMS HOME SALEM À ST-LÉGIER SURÉLÉVATION ET TRANSFORMATION 1999-2002', 'En plus de la rénovation de l’enveloppe et des infrastructures, il s’agissait d’élever le niveau de confort des chambres de cet ancien hôtel par la création de salles de bains individuelles. Pour conserver la capacité d’accueil de 80 lits, l’aile Nord du bâtiment datant des années 70, a été surélevée. En association avec aarc.', 'eben_hezer.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '9', 'Gare CFF de Morges', 'GARE CFF DE MORGES AGRANDISSEMENT ET RESTRUCTURATION 1995-1997', 'Les particularités topographiques du site ont conduit à la mise en place de plusieurs volumes. La gare existante est transformée pour les services des CFF, un nouveau bâtiment commercial est implanté à l’Est du passage inférieur. La nouvelle marquise, symbole fort des gares, constitue l’élément unificateur et dominant de la composition. Cet ouvrage en bois fait face sur toute sa longueur à la place de la gare et abrite dans sa partie Ouest, le hall et le restaurant.\n', 'gare_de_morges2.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '8', 'Maisons jumelles à Tannay', 'MAISONS JUMELLES A TANNAY 1996', 'La cuisine et le séjour ainsi que les 4 chambres de l’étage s’organisent autour d’un patio extérieur sur double niveau, véritable trait d’union de la maison. C’est aussi le prolongement extérieur privatif de chaque habitation. Les services et escaliers des deux logements sont regroupés de part et d’autre du mur mitoyen. Un escalier dérobé situé derrière la cheminée relie le séjour au bureau de l’étage.', 'tannay_jum.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '7', 'Bureaux à Lausanne', 'IMMEUBLE DE BUREAUX A LAUSANNE TRANSFORMATION ET REAMENAGEMENT 1998-2003', 'Swiss Life souhaitait réorganiser et moderniser ses 2400 m2 de bureaux répartis sur 4 niveaux. Les bureaux individuels ainsi que les salles de conférences sont regroupés au Nord. Ces locaux vitrés s’ouvrent sur le bureau paysager, ce qui définit un espace unifié pour chaque de groupe de travail. La transparence est contrôlée par des stores permet de gérer le degré d\'intimité.', 'bureaux_lausanne.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '6', 'Maison à Nyon', 'MAISON INDIVIDUELLE À NYON 1995', 'La maison est formée de deux corps de bâtiment, l\'un réservé à l\'habitation et l\'autre à un atelier- buanderie et à une pièce indépendante à l\'étage. L\'espace d’entrée et de terrasse de la cuisine lie et articule ces deux volumes. La salle à manger de double hauteur constitue le cœur de cette maison. Les matériaux sont laissés naturels : sols en bois, plafonds en béton, armoires en aggloméré verni et façades en lames de cèdre.', 'ruey.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '5', 'Marquises gare de Morges', 'MARQUISES PHOTOVOLTAIQUES DE LA GARE DE MORGES 1994', 'Les marquises sont composées d’un squelette formé d\'un tube horizontal prolongé de nervures et soutenu par des piliers et des cadres. Des panneaux photovoltaïques sont disposés de part et d\'autre du chéneau central et assurent un éclairage nuancé différenciant la zone d’attente du quai de celle d’embarquement.\n', 'marquises_morges.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '4', 'Maison à Lutry', 'MAISON INDIVIDUELLE A LUTRY 1993', 'La maison située dans les vignes se compose d\'une partie amont en maçonnerie comprenant les espaces de services, sur laquelle s’appuie un volume entièrement réalisé en bois qui abrite les espaces de vie. Le séjour s’ouvre latéralement sur le jardin d’hiver qui le sépare de l’aile des chambres. Les façades sont revêtues de lames de cèdre, alors que les parois intérieures sont constituées de panneaux en aggloméré peints.', 'lutry_claudejan.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '3', 'Cure de Montreux', 'CURE DE MONTREUX TRANSFORMATION D\'UN BATIMENT CLASSE MH 1994', 'La réhabilitation de ce bâtiment historique aborde différentes thématiques telles que la réfection de l’enveloppe, la restitutions du décor des façades et la transformation de l\'unique logement qui occupe les trois niveaux supérieurs en deux logements de quatre et cinq pièces. Ce travail s’est fait en collaboration étroite avec une équipe pluridisciplinaire (archéologue, restaurateur, historien…) et le service des Monuments Historiques du Canton de Vaud.', 'cure_montreux.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '2', 'Maison à Bugnaux', 'MAISON VIGNERONNE A BUGNAUX TRANSFORMATION 1990', 'La transformation de cette maison vigneronne a permis de créer trois logements. Le logement principal occupe l’étage et les combles. Le volume de la grange devient le nouveau séjour. L\'espace des parents avec bain, garde-robe et bibliothèque est aménagé au-dessus de la cuisine et des chambres d\'enfants. Une intervention récente a permis la création d\'une mezzanine dans le séjour.', 'bugnaux.jpg' );

INSERT INTO `REALISATIONS` (`id_realisations`, `short_title`, `long_title`, `description`, `image_url` )
VALUES ( '1', 'Maison à Berolle', 'MAISON A BEROLLE TRANSFORMATION 1990', 'Le principe de transformation de cette petite maison repose sur la mise en valeur maximale de sa volumétrie. La partie existante destinée au séjour et aux chambres est restaurée. La salle de bain et la cuisine sont regroupés dans un nouvel espace situé à l\'arrière de la maison. La cuisine, pièce maîtresse de la composition, se prolonge par un jardin d’hiver ouvert sur le sud.', 'berolle.jpg' );



DROP TABLE IF EXISTS `RELATIONS`;
CREATE TABLE `RELATIONS` (
  `id_relation` int(11) NOT NULL auto_increment,
  `id_record` int(11) NOT NULL,
  `url` varchar(100) NOT NULL,
  `page` varchar(100) NOT NULL,
  PRIMARY KEY  (`id_relation`)
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=utf8

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '1', '13', 'espace-nuithonie', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '2', '12', 'station-rer-a-geneve', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '3', '11', 'maison-historique-a-lausanne', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '4', '10', 'ems-à-st-legier', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '5', '9', 'gare-cff-de-morges', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '6', '8', 'maisons-jumelles-a-tannay', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '7', '7', 'bureaux-a-lausanne', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '8', '6', 'maison-a-nyon', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '9', '5', 'marquises-gare-de-morges', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '10', '4', 'maison-a-lutry', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '11', '3', 'cure-de-montreux', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '12', '2', 'maison-a-bugnaux', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '13', '1', 'maison-a-berolle', 'realisations' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '14', '4', 'bâtiment-administratif-a-orbe', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '15', '6', 'centre-paroissial-de-montreux', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '16', '9', 'salle-de-gym-a-lausanne', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '17', '3', 'gare-cff-de-morges', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '18', '1', 'hôtel-de-ville-de-montreux', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '19', '7', 'ecole-a-morges', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '20', '5', 'couverture-des-voies-cff', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '21', '11', 'ecole-a-chermignon', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '22', '2', 'relais-autoroutier-de-bursins', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '23', '8', 'ecole-a-pully', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '24', '10', 'centre-de-creation-scenique', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '25', '12', 'residence-pour-handicapes', 'concours' );

INSERT INTO `RELATIONS` (`id_relation`, `id_record`, `url`, `page` )
VALUES ( '28', '15', 'dechetterie-a-st-prex', 'concours' );



