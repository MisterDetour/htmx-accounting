// global $wpdb;
// $charset_collate = $wpdb->get_charset_collate();

// $sql = "CREATE TABLE `{$wpdb->base_prefix}htmxa_entities` (
//     id bigint unsigned NOT NULL AUTO_INCREMENT,
//     name text NOT NULL,
//     type TINYINT NOT NULL,
//     PRIMARY KEY (id)
// ) $charset_collate;";


// $sql = "CREATE TABLE `{$wpdb->base_prefix}htmxa_transactions` (
// 	id bigint unsigned NOT NULL AUTO_INCREMENT,
// 	type TINYINT NOT NULL,
// 	date datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
// 	entity_id INT NOT NULL,
// 	category_id INT NOT NULL,
// 	amount INT NOT NULL,
// 	description TEXT,
// 	PRIMARY KEY (id)
// ) $charset_collate;";


// $sql = "CREATE TABLE `{$wpdb->base_prefix}htmxa_categories` (
// 	id bigint unsigned NOT NULL AUTO_INCREMENT,
// 	type TINYINT NOT NULL,
// 	name TEXT NOT NULL,
// 	PRIMARY KEY (id)
// ) $charset_collate;";

// require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
// dbDelta($sql);