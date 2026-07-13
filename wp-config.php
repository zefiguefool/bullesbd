<?php
/**
 * La configuration de base de votre installation WordPress.
 *
 * Ce fichier contient les réglages de configuration suivants : réglages MySQL,
 * préfixe de table, clés secrètes, langue utilisée, et ABSPATH.
 * Vous pouvez en savoir plus à leur sujet en allant sur
 * {@link http://codex.wordpress.org/fr:Modifier_wp-config.php Modifier
 * wp-config.php}. C’est votre hébergeur qui doit vous donner vos
 * codes MySQL.
 *
 * Ce fichier est utilisé par le script de création de wp-config.php pendant
 * le processus d’installation. Vous n’avez pas à utiliser le site web, vous
 * pouvez simplement renommer ce fichier en "wp-config.php" et remplir les
 * valeurs.
 *
 * @package WordPress
 */

// ** Réglages MySQL - Votre hébergeur doit vous fournir ces informations. ** //
/** Nom de la base de données de WordPress. */
define('DB_NAME', 'bullesbdcn2017');


/** Utilisateur de la base de données MySQL. */
define('DB_USER', 'bullesbdcn2017');


/** Mot de passe de la base de données MySQL. */
define('DB_PASSWORD', 'Figo2017');


/** Adresse de l’hébergement MySQL. */
define('DB_HOST', 'bullesbdcn2017.mysql.db');


/** Jeu de caractères à utiliser par la base de données lors de la création des tables. */
define('DB_CHARSET', 'utf8');

/** Type de collation de la base de données.
  * N’y touchez que si vous savez ce que vous faites.
  */
define('DB_COLLATE', '');

/**#@+
 * Clés uniques d’authentification et salage.
 *
 * Remplacez les valeurs par défaut par des phrases uniques !
 * Vous pouvez générer des phrases aléatoires en utilisant
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ le service de clefs secrètes de WordPress.org}.
 * Vous pouvez modifier ces phrases à n’importe quel moment, afin d’invalider tous les cookies existants.
 * Cela forcera également tous les utilisateurs à se reconnecter.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'UwSnXwbAa*9s[$9=AA%^E;TZ|21mU#[g%,g@6P%VH{zz0m.Dp= !5T8VjO+R/0A4');

define('SECURE_AUTH_KEY',  'k7<8x]pJUam~$R[`imksx%Y6Lbhs%UrgU3K>_p_G(CmQk~pbf?2@U;s;bI,|9HRb');

define('LOGGED_IN_KEY',    'aVR(w=PyT%Z )JlEVp##Px|0x1bHBL^,ICrTO<7a!mCD,,xA%liZ]FC`H^jo0I71');

define('NONCE_KEY',        '#+cMJR;Pd6GvfPO2=s/W)($;kuwXgg{q~:!iWi%ka5951o=bttak1-YSw4@t=_do');

define('AUTH_SALT',        '|UAdR!_%k(T+3eX?hCdhhrO>oYazf5_C$c7GmVF(sB&|uNF@A#POnGBRJap:0zSW');

define('SECURE_AUTH_SALT', 'XS1IoB:%79Lp*w-z&ZMS(p[|MW_Ya0AKqoI`:1-c{qc;3Xz6a*^Ru>?c:McQ:<vH');

define('LOGGED_IN_SALT',   'B1_d`#EB^re5fF#m_ilYtm|US@7TxK:foM.;V2-y1c<-%)ibD1HrIe}ogIL^?fd1');

define('NONCE_SALT',       'sQ[pe0/~oCDy`7)5ydR<0jb,rJ6XKf.yQ|mC[F#-b)HE?o&>k1>ku{vjj$r/hw% ');

/**#@-*/

/**
 * Préfixe de base de données pour les tables de WordPress.
 *
 * Vous pouvez installer plusieurs WordPress sur une seule base de données
 * si vous leur donnez chacune un préfixe unique.
 * N’utilisez que des chiffres, des lettres non-accentuées, et des caractères soulignés !
 */
$table_prefix  = 'wp_';


/**
 * Pour les développeurs : le mode déboguage de WordPress.
 *
 * En passant la valeur suivante à "true", vous activez l’affichage des
 * notifications d’erreurs pendant vos essais.
 * Il est fortemment recommandé que les développeurs d’extensions et
 * de thèmes se servent de WP_DEBUG dans leur environnement de
 * développement.
 *
 * Pour plus d’information sur les autres constantes qui peuvent être utilisées
 * pour le déboguage, rendez-vous sur le Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', false);

/* C’est tout, ne touchez pas à ce qui suit ! */

/** Chemin absolu vers le dossier de WordPress. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Réglage des variables de WordPress et de ses fichiers inclus. */
require_once(ABSPATH . 'wp-settings.php');