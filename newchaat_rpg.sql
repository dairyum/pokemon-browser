-- phpMyAdmin SQL Dump
-- version 4.1.8
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Feb 25, 2015 at 11:31 PM
-- Server version: 5.5.40-MariaDB-cll-lve
-- PHP Version: 5.4.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;


-- --------------------------------------------------------

--
-- Table structure for table `badges`
--

CREATE TABLE IF NOT EXISTS `badges` (
  `id` int(11) NOT NULL,
  `region` int(11) NOT NULL,
  `badge` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `bag`
--

CREATE TABLE IF NOT EXISTS `bag` (
  `id` int(99) NOT NULL,
  `owner_id` int(99) NOT NULL,
  `item_id` int(99) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `amount` int(99) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `bana`
--

CREATE TABLE IF NOT EXISTS `bana` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `user` varchar(255) NOT NULL,
  `appeal` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `banned`
--

CREATE TABLE IF NOT EXISTS `banned` (
  `ban_id` int(99) NOT NULL AUTO_INCREMENT,
  `user_id` int(99) DEFAULT NULL,
  `user_name` varchar(99) DEFAULT NULL,
  `user_ip` varchar(99) DEFAULT NULL,
  `reason` text,
  `mod_id` int(99) NOT NULL,
  `mod_name` varchar(99) NOT NULL,
  PRIMARY KEY (`ban_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `battle`
--

CREATE TABLE IF NOT EXISTS `battle` (
  `user` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT 'f',
  `attack` bigint(60) NOT NULL DEFAULT '100',
  `hp` bigint(60) NOT NULL DEFAULT '100',
  `speciala` bigint(60) NOT NULL DEFAULT '100',
  `speciald` bigint(60) NOT NULL DEFAULT '100',
  `maxhp` bigint(60) NOT NULL DEFAULT '100',
  `image` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '/images/Pokemon/Shiny/Blissey.png',
  `name` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT 'Training Bag',
  `exp gain` bigint(60) NOT NULL DEFAULT '200',
  `exp loss` bigint(60) NOT NULL DEFAULT '100',
  `yourhp` int(11) NOT NULL DEFAULT '200',
  `enemy attack` int(11) NOT NULL,
  `max hp` int(11) NOT NULL,
  `enemy max hp` int(11) NOT NULL,
  `enemyid` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `battle_logs`
--

CREATE TABLE IF NOT EXISTS `battle_logs` (
  `user_id` int(11) NOT NULL,
  `x` int(11) NOT NULL,
  `y` int(11) NOT NULL,
  `time` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `blab_ban`
--

CREATE TABLE IF NOT EXISTS `blab_ban` (
  `ban_id` int(11) NOT NULL,
  `ban_name` varchar(64) NOT NULL,
  `ban_ip` varchar(15) NOT NULL,
  `timestamp` int(11) NOT NULL,
  `ban_reason` varchar(255) NOT NULL
) ENGINE=MEMORY DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `blab_iplog`
--

CREATE TABLE IF NOT EXISTS `blab_iplog` (
  `usr_id` int(11) NOT NULL,
  `usr_name` varchar(255) NOT NULL,
  `ipaddr` varchar(15) NOT NULL,
  `timestamp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `blab_lines`
--

CREATE TABLE IF NOT EXISTS `blab_lines` (
  `line_id` int(11) NOT NULL AUTO_INCREMENT,
  `from_id` int(11) NOT NULL,
  `from_name` varchar(64) NOT NULL,
  `timestamp` int(11) NOT NULL,
  `line_txt` text NOT NULL,
  PRIMARY KEY (`line_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `blab_online`
--

CREATE TABLE IF NOT EXISTS `blab_online` (
  `usr_id` int(11) NOT NULL,
  `usr_name` varchar(64) NOT NULL,
  `usr_ip` varchar(15) NOT NULL,
  `rtime` int(11) NOT NULL
) ENGINE=MEMORY DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `blab_paintings`
--

CREATE TABLE IF NOT EXISTS `blab_paintings` (
  `p_id` int(11) NOT NULL AUTO_INCREMENT,
  `p_srx` text NOT NULL,
  `p_sry` text NOT NULL,
  `p_src` text NOT NULL,
  `p_bgc` char(6) NOT NULL,
  `p_views` int(11) NOT NULL,
  `timestamp` int(11) NOT NULL,
  `usr_id` int(11) NOT NULL,
  `usr_name` varchar(255) NOT NULL,
  PRIMARY KEY (`p_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `blab_settings`
--

CREATE TABLE IF NOT EXISTS `blab_settings` (
  `set_id` varchar(16) NOT NULL,
  `set_value` text NOT NULL,
  `set_fast` smallint(6) NOT NULL,
  PRIMARY KEY (`set_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blab_settings`
--

INSERT INTO `blab_settings` (`set_id`, `set_value`, `set_fast`) VALUES
('acp_attempts', '180', 0),
('acp_key', '0db84dff89b8662526cb1834eb9158c2', 0),
('acp_lhours', '2', 0),
('acp_timezone', '0', 0),
('activation', '0', 0),
('admin_css', '1', 0),
('admin_lang', '0', 0),
('ajax_delay', '500', 0),
('ajax_update', '6', 0),
('cookie_salt', '454ee27fae495db1', 0),
('default_effects', '2', 0),
('default_language', '5', 0),
('default_mail', 'noreply@pkmnsaturn.x10host.com', 0),
('default_sound1', '4', 0),
('default_sound2', '6', 0),
('default_sound3', '9', 0),
('default_sound4', '7', 0),
('default_timeform', '0', 0),
('del_gbuddies', '1', 0),
('faq_page', '<div style="margin:10px">\r\n\r\n<div style="font-weight:bold">\r\n<span style="font-weight:normal">01.</span> \r\n<span class="link_color" onclick="help_all(0);return show_help(''s0'')">Quick start</span></div>\r\n<div id="s0" style="display:block;margin:8px;text-align:justify">Welcome to our chat! Here you can find some information that will help you become familiar with the features that our chat offers. \r\nPlease keep in mind that depending on the settings set by the administrator of this chat the information below might not be 100% accurate.</div>\r\n\r\n<div style="font-weight:bold">\r\n<span style="font-weight:normal">02.</span> \r\n<span class="link_color" onclick="help_all(0);return show_help(''s1'')">Settings</span></div>\r\n<div id="s1" style="display:none;margin:8px;text-align:justify">You can easily alter the settings of the chat - click on SETTINGS at the top of the chat window.\r\nSelect your preferred language, timezone, time format, sound alerts etc.</div>\r\n\r\n<div style="font-weight:bold">\r\n<span style="font-weight:normal">03.</span> \r\n<span class="link_color" onclick="help_all(0);return show_help(''s2'')">Profile</span></div>\r\n<div id="s2" style="display:none;margin:8px;text-align:justify">\r\nWhen you need to set a new password, retype it carefully and also make sure that you enter a correct old password. \r\nIf you are a guest user the old password is automatically set for you.\r\nIf you are a guest user and you want to save your profile, you have to enter a valid email address.</div>\r\n\r\n<br />\r\n<span class="link_color" onclick="help_all(1);return false">Show all</span>\r\n<b>&middot;</b>\r\n<span class="link_color" onclick="help_all(0);return false">Hide all</span>\r\n</div>', 1),
('guests', '1', 0),
('iplog_on', '1', 0),
('logo', '<img src="ui/images/logo.png" style="float:right;margin-right:5px" alt="" />', 0),
('meta_desc', '', 0),
('meta_keyw', '', 0),
('mssg_history', '17520', 0),
('notebook', '...', 1),
('optimize_tbl', '1', 0),
('post_interv', '2000', 0),
('post_length', '128', 0),
('register', '1', 0),
('show_topic', '1', 0),
('style_delivery', 'td,p,div,input,select,textarea{font-size:9pt;font-family:verdana, sans-serif;text-align:left}\r\ninput,select,textarea{color:#000000;background-color:#FFFFFF;padding:2px;border-width:0px;box-sizing:border-box}\r\n.bgcolor_overal{color:#FFFFFF;background-color:#823E26}\r\n.bgcolor_panel_bars{color:#FFFFFF;background-color:#5E2D1B}\r\n.bgcolor_panel_content{color:#FFFFFF;background-color:#733721}\r\n.bgcolor_top_bar{color:#FFFFFF;background-color:#5E2D1B}\r\n.bgcolor_bottom_bar{color:#FFFFFF;background-color:#5E2D1B}\r\n.title1{font-size:12pt;font-weight:bold;text-transform:uppercase}\r\n.title2{font-size:9pt;font-weight:bold;text-transform:uppercase}\r\n.text_small{font-size:8pt}\r\n.panels_extra{border-radius:5pt;box-shadow:2px 2px 2px #31170D}\r\n.boxes_extra{border-radius:5pt;box-shadow:2px 2px 2px #31170D}\r\n.topbar_extra{box-shadow:2px 2px 2px #31170D;opacity:0.6;}\r\n.bottombar_extra{box-shadow:2px -2px 2px #31170D;opacity:0.6;}\r\n.textbox_extra{border:1px solid #823E26;box-shadow:2px 2px 2px #31170D}\r\n.body_extra{background-image:url(ui/images/bg_circles.png);background-repeat:no-repeat}\r\n.link_color{color:#FFF01C;cursor:pointer}\r\n.oo{font-weight:bold;line-height:13px;white-space:nowrap;color:#FFF01C;margin-left:8px}', 0),
('style_template', '\r\ntd,p,div,input,select,textarea{font-size:[15];font-family:[3];text-align:left}\r\ninput,select,textarea{color:#[13];background-color:#[14];padding:2px;border-width:0px;box-sizing:border-box}\r\n.bgcolor_overal{color:#[1];background-color:#[2]}\r\n.bgcolor_panel_bars{color:#[9];background-color:#[10]}\r\n.bgcolor_panel_content{color:#[11];background-color:#[12]}\r\n.bgcolor_top_bar{color:#[5];background-color:#[6]}\r\n.bgcolor_bottom_bar{color:#[7];background-color:#[8]}\r\n.title1{font-size:[17];font-weight:bold;text-transform:uppercase}\r\n.title2{font-size:[18];font-weight:bold;text-transform:uppercase}\r\n.text_small{font-size:[16]}\r\n.panels_extra{[19]}\r\n.boxes_extra{[20]}\r\n.topbar_extra{[21]}\r\n.bottombar_extra{[22]}\r\n.textbox_extra{[23]}\r\n.body_extra{[24]}\r\n.link_color{color:#[4];cursor:pointer}\r\n.oo{font-weight:bold;line-height:13px;white-space:nowrap;color:#[4];margin-left:8px}\r\n', 1),
('title', 'BlaB!', 0),
('url', 'http://pkmnsaturn.x10host.com/Legionchat/blab71/', 0),
('wrong_acp', '0', 0);

-- --------------------------------------------------------

--
-- Table structure for table `blab_style`
--

CREATE TABLE IF NOT EXISTS `blab_style` (
  `sid` smallint(6) NOT NULL,
  `value` text NOT NULL,
  `desktop` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blab_style`
--

INSERT INTO `blab_style` (`sid`, `value`, `desktop`) VALUES
(1, 'FFFFFF', 1),
(2, '823E26', 1),
(3, 'verdana, sans-serif', 1),
(4, 'FFF01C', 1),
(5, 'FFFFFF', 1),
(6, '5E2D1B', 1),
(7, 'FFFFFF', 1),
(8, '5E2D1B', 1),
(9, 'FFFFFF', 1),
(10, '5E2D1B', 1),
(11, 'FFFFFF', 1),
(12, '733721', 1),
(13, '000000', 1),
(14, 'FFFFFF', 1),
(15, '9pt', 1),
(16, '8pt', 1),
(17, '12pt', 1),
(18, '9pt', 1),
(19, 'border-radius:5pt;box-shadow:2px 2px 2px #31170D', 1),
(20, 'border-radius:5pt;box-shadow:2px 2px 2px #31170D', 1),
(21, 'box-shadow:2px 2px 2px #31170D;opacity:0.6;', 1),
(22, 'box-shadow:2px -2px 2px #31170D;opacity:0.6;', 1),
(23, 'border:1px solid #823E26;box-shadow:2px 2px 2px #31170D', 1),
(24, 'background-image:url(ui/images/bg_circles.png);background-repeat:no-repeat', 1);

-- --------------------------------------------------------

--
-- Table structure for table `blab_users`
--

CREATE TABLE IF NOT EXISTS `blab_users` (
  `usr_id` int(11) NOT NULL AUTO_INCREMENT,
  `usr_name` varchar(64) NOT NULL,
  `usr_pass` char(32) NOT NULL,
  `usr_mail` varchar(64) NOT NULL,
  `usr_join_date` int(11) NOT NULL,
  `usr_status` varchar(8) NOT NULL,
  PRIMARY KEY (`usr_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `challenge1`
--

CREATE TABLE IF NOT EXISTS `challenge1` (
  `username` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE IF NOT EXISTS `chat` (
  `ID` int(5) NOT NULL AUTO_INCREMENT,
  `Poster` varchar(255) NOT NULL,
  `Message` varchar(255) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `collection`
--

CREATE TABLE IF NOT EXISTS `collection` (
  `id` int(60) NOT NULL,
  `name` varchar(122) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE IF NOT EXISTS `comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `article_id` int(99) NOT NULL,
  `poster_id` int(99) NOT NULL,
  `content` text NOT NULL,
  `posted_date` int(99) NOT NULL,
  `edited_by_id` int(99) DEFAULT NULL,
  `edited_date` int(99) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `daily`
--

CREATE TABLE IF NOT EXISTS `daily` (
  `user` varchar(60) NOT NULL,
  `time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `donation`
--

CREATE TABLE IF NOT EXISTS `donation` (
  `donation_id` int(11) NOT NULL AUTO_INCREMENT,
  `pokedex_id` bigint(60) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type_id` int(1) NOT NULL,
  `type_name` varchar(40) NOT NULL,
  `price` int(11) NOT NULL,
  PRIMARY KEY (`donation_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `donation`
--

INSERT INTO `donation` (`donation_id`, `pokedex_id`, `name`, `type_id`, `type_name`, `price`) VALUES
(1, 152, 'Lugia', 2, 'Shiny', 0);

-- --------------------------------------------------------

--
-- Table structure for table `effective`
--

CREATE TABLE IF NOT EXISTS `effective` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `type` varchar(255) COLLATE latin1_general_ci DEFAULT NULL,
  `super1` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `super2` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `super3` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `super4` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `super5` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `poor1` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `poor2` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `poor3` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `poor4` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `poor5` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `poor6` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `poor7` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `none` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci AUTO_INCREMENT=19 ;

--
-- Dumping data for table `effective`
--

INSERT INTO `effective` (`id`, `type`, `super1`, `super2`, `super3`, `super4`, `super5`, `poor1`, `poor2`, `poor3`, `poor4`, `poor5`, `poor6`, `poor7`, `none`) VALUES
(1, 'Normal', '0', '0', '0', '0', '0', 'Rock', 'Steel', '0', '0', '0', '0', '0', 'Ghost'),
(2, 'Fire', 'Grass', 'Ice', 'Bug', 'Steel', '0', 'Fire', 'Water', 'Rock', 'Dragon', '0', '0', '0', '0'),
(3, 'Water', 'Fire', 'Ground', 'Rock', '0', '0', 'Water', 'Electric', 'Grass', 'Dragon', '0', '0', '0', '0'),
(4, 'Electric', 'Water', 'Flying', '0', '0', '0', 'Electric', 'Grass', 'Dragon', '0', '0', '0', '0', 'Ground'),
(5, 'Grass', 'Water', 'Ground', 'Rock', '0', '0', 'Fire', 'Grass', 'Poison', 'Flying', 'Bug', 'Dragon', 'Steel', '0'),
(6, 'Ice', 'Grass', 'Ground', 'Flying', 'Rock', 'Dragon', 'Water', 'Ice', 'Steel', '0', '0', '0', '0', '0'),
(7, 'Fighting', 'Normal', 'Ice', 'Rock', 'Steel', 'Dark', 'Poison', 'Flying', 'Psychic', 'Bug', '0', '0', '0', 'Ghost'),
(8, 'Poison', 'Grass', 'Bug', '0', '0', '0', 'Poison', 'Ground', 'Rock', 'Ghost', '0', '0', '0', 'Steel'),
(9, 'Ground', 'Fire', 'Electric', 'Poison', 'Rock', 'Steel', 'Grass', 'Bug', '0', '0', '0', '0', '0', 'Flying'),
(10, 'Flying', 'Grass', 'Fighting', 'Bug', '0', '0', 'Electric', 'Rock', 'Steel', '0', '0', '0', '0', '0'),
(11, 'Psychic', 'Fighting', 'Poison', '0', '0', '0', 'Psychic', 'Steel', '0', '0', '0', '0', '0', 'Dark'),
(12, 'Bug', 'Grass', 'Psychic', 'Dark', '0', '0', 'Fire', 'Fighting', 'Flying', 'Ghost', 'Steel', '0', '0', '0'),
(13, 'Bug', 'Grass', 'Psychic', 'Dark', '0', '0', 'Fire', 'Fighting', 'Flying', 'Ghost', 'Steel', '0', '0', '0'),
(14, 'Rock', 'Fire', 'Ice', 'Flying', 'Bug', '0', 'Fighting', 'Ground', 'Steel', '0', '0', '0', '0', '0'),
(15, 'Ghost', 'Psychic', 'Ghost', '0', '0', '0', 'Steel', 'Dark', '0', '0', '0', '0', '0', 'Normal'),
(16, 'Dragon', 'Dragon', '0', '0', '0', '0', 'Steel', '0', '0', '0', '0', '0', '0', '0'),
(17, 'Steel', 'Ice', 'Rock', '0', '0', '0', 'Fire', 'Water', 'Grass', 'Steel', '0', '0', '0', '0'),
(18, 'Dark', 'Psychic', 'Ghost', '0', '0', '0', 'Fighting', 'Steel', 'Dark', '0', '0', '0', '0', '0');

-- --------------------------------------------------------

--
-- Table structure for table `eh`
--

CREATE TABLE IF NOT EXISTS `eh` (
  `ehh` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE IF NOT EXISTS `event` (
  `username` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `evolution`
--

CREATE TABLE IF NOT EXISTS `evolution` (
  `pid` bigint(60) NOT NULL,
  `name` varchar(255) NOT NULL,
  `epid` bigint(255) NOT NULL,
  `ename` varchar(255) NOT NULL,
  `elevel` int(6) NOT NULL,
  `happiness` int(60) NOT NULL DEFAULT '0',
  `item` int(10) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `evolution`
--

INSERT INTO `evolution` (`pid`, `name`, `epid`, `ename`, `elevel`, `happiness`, `item`) VALUES
(1, 'Bulbasaur', 2, 'Ivysaur', 16, 0, 0),
(2, 'Ivysaur', 3, 'Venusaur', 36, 0, 0),
(4, 'Charmander', 5, 'Charmeleon', 16, 0, 0),
(5, 'Charmeleon', 6, 'Charizard', 36, 0, 0),
(7, 'Squirtle', 8, 'Wartortle', 16, 0, 0),
(8, 'Wartortle', 9, 'Blastoise', 32, 0, 0),
(10, 'Caterpie', 11, 'Metapod', 7, 0, 0),
(11, 'Metapod', 12, 'Butterfree', 12, 0, 0),
(13, 'Weedle', 14, 'Kakuna', 7, 0, 0),
(14, 'Kakuna', 15, 'Beedrill', 12, 0, 0),
(16, 'Pidgey', 17, 'Pidgeotto', 18, 0, 0),
(17, 'Pidgeotto', 18, 'Pidgeot', 36, 0, 0),
(19, 'Rattata', 20, 'Raticate', 20, 0, 0),
(21, 'Spearow', 22, 'Fearow', 20, 0, 0),
(23, 'Ekans', 24, 'Arbok', 22, 0, 0),
(25, 'Pikachu', 26, 'Raichu', 25, 0, 0),
(27, 'Sandshrew', 28, 'Sandslash', 22, 0, 0),
(29, 'Nidoran F', 30, 'Nidorina', 16, 0, 0),
(30, 'Nidorina', 31, 'Nidoqueen', 32, 0, 0),
(32, 'Nidoran M', 33, 'Nidorino', 16, 0, 0),
(33, 'Nidorino', 34, 'Nidoking', 32, 0, 0),
(35, 'Clefairy', 36, 'Clefable', 30, 0, 0),
(37, 'Vulpix', 38, 'Ninetales', 40, 0, 0),
(39, 'Jigglypuff', 40, 'Wigglytuff', 45, 0, 0),
(41, 'Zubat', 42, 'Golbat', 22, 0, 0),
(100, 'Voltorb', 101, 'Electrode', 30, 0, 0),
(42, 'Golbat', 169, 'Crobat', 45, 0, 0),
(43, 'Oddish', 44, 'Gloom', 21, 0, 0),
(46, 'Paras', 47, 'Parasect', 24, 0, 0),
(48, 'Venonat', 49, 'Venomoth', 31, 0, 0),
(50, 'Diglett', 51, 'Dugtrio', 26, 0, 0),
(52, 'Meowth', 53, 'Persian', 28, 0, 0),
(54, 'Psyduck', 55, 'Golduck', 33, 0, 0),
(56, 'Mankey', 57, 'Primeape', 28, 0, 0),
(58, 'Growlithe', 59, 'Arcanine', 45, 0, 0),
(60, 'Poliwag', 61, 'Poliwhirl', 25, 0, 0),
(63, 'Abra', 64, 'Kadabra', 16, 0, 0),
(64, 'Kadabra', 65, 'Alakazam', 45, 0, 0),
(66, 'Machop', 67, 'Machoke', 28, 0, 0),
(67, 'Machoke', 68, 'Machamp', 45, 0, 0),
(69, 'Bellsprout', 70, 'Weepinbell', 21, 0, 0),
(70, 'Weepinbell', 71, 'Victreebel', 45, 0, 0),
(72, 'Tentacool', 73, 'Tentacruel', 30, 0, 0),
(74, 'Geodude', 75, 'Graveler', 25, 0, 0),
(75, 'Graveler', 76, 'Golem', 45, 0, 0),
(77, 'Ponyta', 78, 'Rapidash', 40, 0, 0),
(81, 'Magnemite', 82, 'Magneton', 30, 0, 0),
(82, 'Magneton', 462, 'Magnezone', 45, 0, 0),
(84, 'Doduo', 85, 'Dodrio', 31, 0, 0),
(86, 'Seel', 87, 'Dewgong', 34, 0, 0),
(88, 'Grimer', 89, 'Muk', 38, 0, 0),
(90, 'Shellder', 91, 'Cloyster', 45, 0, 0),
(92, 'Gastly', 93, 'Haunter', 25, 0, 0),
(93, 'Haunter', 94, 'Gengar', 45, 0, 0),
(95, 'Onix', 208, 'Steelix', 45, 0, 0),
(96, 'Drowzee', 97, 'Hypno', 26, 0, 0),
(102, 'Exeggcute', 103, 'Exeggutor', 45, 0, 0),
(104, 'Cubone', 105, 'Marowak', 28, 0, 0),
(102, 'Lickitung', 163, 'LickiLicky', 45, 0, 0),
(109, 'Koffing', 110, 'Weezing', 35, 0, 0),
(111, 'Rhyhorn', 112, 'Rhydon', 42, 0, 0),
(112, 'Rhydon', 464, 'Rhyperior', 45, 0, 0),
(440, 'Happiny', 113, 'Chansey', 45, 0, 0),
(113, 'Chansey', 242, 'Blissey', 55, 0, 0),
(114, 'Tangela', 465, 'Tangrowth', 46, 0, 0),
(116, 'Horsea', 117, 'Seadra', 32, 0, 0),
(117, 'Seadra', 230, 'Kingdra', 45, 0, 0),
(118, 'Goldeen', 119, 'Seaking', 33, 0, 0),
(120, 'Staryu', 121, 'Starmie', 45, 0, 0),
(439, 'Mime Jr.', 122, 'Mr. Mime', 45, 0, 0),
(123, 'Scyther', 212, 'Scizor', 45, 0, 0),
(238, 'Smoochum', 124, 'Jynx', 30, 0, 0),
(239, 'Elekid', 125, 'Electabuzz', 30, 0, 0),
(125, 'Electabuzz', 466, 'Electivire', 45, 0, 0),
(240, 'Magby', 126, 'Magmar', 30, 0, 0),
(126, 'Magmar', 467, 'Magmorter', 45, 0, 0),
(129, 'Magikarp', 130, 'Gyarados', 20, 0, 0),
(137, 'Porygon', 233, 'Porygon2', 45, 0, 0),
(233, 'Porygon2', 474, 'Porygon-Z', 55, 0, 0),
(138, 'Omanyte', 139, 'Omastar', 40, 0, 0),
(140, 'Kabuto', 141, 'Kabutops', 40, 0, 0),
(446, 'Munchlax', 143, 'Snorlax', 45, 0, 0),
(147, 'Dratini', 148, 'Dragonair', 30, 0, 0),
(148, 'Dragonair', 149, 'Dragonite', 55, 0, 0),
(98, 'Krabby', 99, 'Kingler', 28, 0, 0),
(0, '', 0, '', 0, 0, 0),
(152, 'Chikorita', 153, 'Bayleef', 16, 0, 0),
(153, 'Bayleef', 154, 'Meganium', 32, 0, 0),
(155, 'Cyndaquil', 156, 'Quilava', 14, 0, 0),
(156, 'Quilava', 157, 'Typhlosion', 36, 0, 0),
(158, 'Totodile', 159, 'Croconaw', 18, 0, 0),
(159, 'Croconaw', 160, 'Ferligatr', 30, 0, 0),
(161, 'Sentret', 162, 'Furret', 15, 0, 0),
(163, 'HootHoot', 164, 'Noctowl', 20, 0, 0),
(165, 'Ledyba', 166, 'Ledian', 18, 0, 0),
(167, 'Spinarak', 168, 'Ariados', 22, 0, 0),
(170, 'Chinchou', 171, 'Lanturn', 27, 0, 0),
(175, 'Togepi', 176, 'Togetic', 45, 0, 0),
(176, 'Togetic', 468, 'Togekiss', 55, 0, 0),
(177, 'Natu', 178, 'Xatu', 25, 0, 0),
(179, 'Mareep', 180, 'Flaffy', 15, 0, 0),
(180, 'Flaffy', 181, 'Ampharos', 30, 0, 0),
(198, 'Azurill', 183, 'Marill', 15, 0, 0),
(183, 'Marill', 184, 'Azumarill', 20, 0, 0),
(438, 'Bonsly', 185, 'Sudowoodo', 45, 0, 0),
(187, 'Hoppip', 188, 'Skiploom', 18, 0, 0),
(188, 'Skiploom', 189, 'Jumpluff', 27, 0, 0),
(190, 'Aipom', 424, 'Ambipom', 45, 0, 0),
(191, 'Sunkern', 192, 'Sunflora', 45, 0, 0),
(193, 'Yanma', 469, 'Yanmega', 45, 0, 0),
(194, 'Wooper', 195, 'Quagsire', 20, 0, 0),
(198, 'Murkrow', 430, 'Honchkrow', 45, 0, 0),
(200, 'Misdreavus', 429, 'Mismagius', 45, 0, 0),
(360, 'Wynaut', 202, 'Wobbufet', 15, 0, 0),
(204, 'Pineco', 205, 'Forretress', 31, 0, 0),
(207, 'Gligar', 472, 'Gliscor', 45, 0, 0),
(209, 'Snubbull', 210, 'Granbull', 23, 0, 0),
(215, 'Sneasel', 461, 'Weavile', 25, 0, 0),
(216, 'Teddiursa', 217, 'Ursaring', 30, 0, 0),
(218, 'Slugma', 219, 'Magcargo', 38, 0, 0),
(220, 'Swinub', 221, 'Piloswine', 15, 0, 0),
(221, 'Piloswine', 473, 'Mamoswine', 45, 0, 0),
(223, 'Remoraid', 224, 'Octillery', 25, 0, 0),
(458, 'Mantyke', 226, 'Mantine', 45, 0, 0),
(228, 'Houndour', 229, 'Houndoom', 24, 0, 0),
(231, 'Phanpy', 232, 'Donphan', 25, 0, 0),
(246, 'Larvitar', 247, 'Pupitar', 30, 0, 0),
(247, 'Pupitar', 248, 'Tyranitar', 55, 0, 0),
(252, 'Treecko', 253, 'Grovyle', 16, 0, 0),
(253, 'Grovyle', 254, 'Sceptile', 36, 0, 0),
(255, 'Torchic', 256, 'Combusken', 16, 0, 0),
(256, 'Combusken', 257, 'Blaziken', 36, 0, 0),
(258, 'Mudkip', 259, 'Marshtomp', 16, 0, 0),
(259, 'Marshtomp', 260, 'Swampert', 36, 0, 0),
(261, 'Poochyena', 262, 'Mightyena', 18, 0, 0),
(263, 'Zigzagoon', 264, 'Linoone', 20, 0, 0),
(270, 'Lotad', 271, 'Lombre', 14, 0, 0),
(271, 'Lombre', 272, 'Ludicolo', 45, 0, 0),
(273, 'Seedot', 274, 'Nuzelf', 14, 0, 0),
(274, 'Nuzelf', 275, 'Shiftry', 45, 0, 0),
(276, 'Taillow', 277, 'Swellow', 22, 0, 0),
(278, 'Wingull', 279, 'Pelipper', 25, 0, 0),
(280, 'Ralts', 281, 'Kirlia', 20, 0, 0),
(283, 'Surskit', 284, 'Masquerain', 22, 0, 0),
(285, 'Shroomish', 286, 'Breloom', 23, 0, 0),
(287, 'Slakoth', 288, 'Vigoroth', 18, 0, 0),
(288, 'Vigoroth', 289, 'Slaking', 36, 0, 0),
(293, 'Whismur', 294, 'Loudred', 20, 0, 0),
(294, 'Loudred', 295, 'Exploud', 40, 0, 0),
(296, 'Makuhita', 297, 'Hariyama', 24, 0, 0),
(299, 'Nosepass', 476, 'Probopass', 45, 0, 0),
(300, 'Skitty', 301, 'Delcatty', 45, 0, 0),
(304, 'Aron', 305, 'Lairon', 32, 0, 0),
(305, 'Lairon', 306, 'Aggron', 42, 0, 0),
(307, 'Meditate', 308, 'Medicham', 37, 0, 0),
(309, 'Electrike', 310, 'Manectric', 26, 0, 0),
(406, 'Budew', 315, 'Roselia', 45, 0, 0),
(315, 'Roselia', 407, 'Roserade', 55, 0, 0),
(316, 'Gulpin', 317, 'Swalot', 26, 0, 0),
(318, 'Carvanah', 319, 'Sharpedo', 30, 0, 0),
(320, 'Wailmer', 321, 'Wailord', 40, 0, 0),
(322, 'Numel', 323, 'Camerupt', 33, 0, 0),
(325, 'Spoink', 326, 'Grumpig', 32, 0, 0),
(328, 'Tranpinch', 329, 'Vibrava', 35, 0, 0),
(330, 'Vibrava', 331, 'Flygon', 45, 0, 0),
(331, 'Cacnea', 332, 'Cactune', 32, 0, 0),
(333, 'Swablu', 334, 'Altaria', 35, 0, 0),
(339, 'Barboach', 340, 'Whiscash', 30, 0, 0),
(341, 'Corphish', 342, 'Crawdaunt', 30, 0, 0),
(343, 'Baltoy', 344, 'Claydol', 36, 0, 0),
(345, 'Lileep', 346, 'Cradily', 40, 0, 0),
(347, 'Anorith', 348, 'Armaldo', 40, 0, 0),
(349, 'Feebas', 350, 'Milotic', 45, 0, 0),
(353, 'Shuppet', 354, 'Banette', 37, 0, 0),
(355, 'Duskull', 356, 'Duskclops', 37, 0, 0),
(356, 'Dusclops', 357, 'Dusknoir', 45, 0, 0),
(433, 'Chingling', 358, 'Chimecho', 45, 0, 0),
(363, 'Spheal', 364, 'Sealeo', 32, 0, 0),
(364, 'Sealeo', 365, 'Walrein', 44, 0, 0),
(371, 'Bagon', 372, 'Shelgon', 30, 0, 0),
(372, 'Shelgon', 373, 'Salamence', 50, 0, 0),
(374, 'Beldum', 375, 'Metang', 20, 0, 0),
(375, 'Metang', 376, 'Metagross', 45, 0, 0),
(172, 'Pichu', 25, 'Pikachu', 15, 0, 0),
(387, 'Turtwig', 388, 'Grotle', 18, 0, 0),
(388, 'Grotle', 389, 'Torterra', 32, 0, 0),
(390, 'Chimchar', 391, 'Monferno', 14, 0, 0),
(391, 'Monferno', 392, 'Infernape', 36, 0, 0),
(393, 'Piplup', 394, 'Prinplup', 16, 0, 0),
(394, 'Prinplup', 395, 'Empoleon', 36, 0, 0),
(396, 'Starly', 397, 'Staravia', 14, 0, 0),
(397, 'Staravia', 398, 'Staraptor', 34, 0, 0),
(399, 'Bidoof', 400, 'Bibarel', 15, 0, 0),
(401, 'Kricketot', 402, 'Kricketune', 10, 0, 0),
(403, 'Shinx', 404, 'Luxio', 15, 0, 0),
(404, 'Luxio', 405, 'Luxray', 30, 0, 0),
(406, 'Budew', 315, 'Roselia', 50, 0, 0),
(315, 'Roselia', 407, 'Roserade', 50, 0, 0),
(408, 'Cranidos', 409, 'Rampardos', 30, 0, 0),
(410, 'Shieldon', 411, 'Bastiodon', 30, 0, 0),
(412, 'Burmy', 413, 'Wormadam', 20, 0, 0),
(412, 'Burmy', 414, 'Mothim', 20, 0, 0),
(415, 'Combee', 416, 'Vespiquen', 21, 0, 0),
(418, 'Buizel', 419, 'Floatzel', 26, 0, 0),
(420, 'Cherubi', 421, 'Cherrim', 25, 0, 0),
(422, 'Shellos', 423, 'Gastrodon', 30, 0, 0),
(190, 'Aipom', 424, 'Ambipom', 50, 0, 0),
(425, 'Drifloon', 426, 'Drifblim', 28, 0, 0),
(427, 'Buneary', 428, 'Loppuny', 50, 0, 0),
(133, 'Eevee', 134, 'Vaporeon', 50, 0, 0),
(133, 'Eevee', 135, 'Jolteon', 50, 0, 0),
(133, 'Eevee', 136, 'Flareon', 50, 0, 0),
(133, 'Eevee', 196, 'Espeon', 50, 0, 0),
(133, 'Eevee', 197, 'Umbreon', 50, 0, 0),
(447, 'Riolu', 448, 'Lucario', 50, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `gym`
--

CREATE TABLE IF NOT EXISTS `gym` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `pokedex_id` int(99) NOT NULL,
  `name` varchar(60) NOT NULL,
  `owner_id` int(99) NOT NULL,
  `nickname` varchar(41) NOT NULL,
  `type` int(1) NOT NULL DEFAULT '1',
  `experience` int(255) NOT NULL DEFAULT '125',
  `level` int(99) NOT NULL DEFAULT '5',
  `gender` varchar(20) NOT NULL DEFAULT 'Male',
  `price` int(255) NOT NULL,
  `move_slot_1` int(99) NOT NULL DEFAULT '1',
  `move_slot_2` int(99) NOT NULL DEFAULT '2',
  `move_slot_3` int(99) NOT NULL DEFAULT '3',
  `move_slot_4` int(99) NOT NULL DEFAULT '4',
  `slot` int(1) NOT NULL DEFAULT '1',
  `attack` bigint(20) NOT NULL DEFAULT '0',
  `defense` bigint(20) NOT NULL DEFAULT '0',
  `hp` bigint(20) NOT NULL DEFAULT '0',
  `speed` bigint(60) NOT NULL,
  `spattack` bigint(60) NOT NULL,
  `spdeffense` bigint(60) NOT NULL,
  `region_id` int(11) NOT NULL DEFAULT '1',
  `badge` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

--
-- Dumping data for table `gym`
--

INSERT INTO `gym` (`id`, `pokedex_id`, `name`, `owner_id`, `nickname`, `type`, `experience`, `level`, `gender`, `price`, `move_slot_1`, `move_slot_2`, `move_slot_3`, `move_slot_4`, `slot`, `attack`, `defense`, `hp`, `speed`, `spattack`, `spdeffense`, `region_id`, `badge`) VALUES
(1, 74, 'Brock', 1, '', 1, 125, 12, 'Male', 0, 1, 2, 3, 4, 1, 36, 42, 40, 17, 20, 20, 1, 1),
(2, 121, 'Misty', 2, '', 1, 125, 21, 'Male', 0, 1, 2, 3, 4, 1, 49, 54, 64, 67, 60, 54, 1, 2),
(3, 26, 'Lt. Surge', 3, '', 1, 125, 24, 'Male', 0, 1, 2, 3, 4, 1, 63, 45, 72, 68, 63, 58, 1, 3),
(4, 45, 'Erika', 4, '', 1, 125, 29, 'Male', 0, 1, 2, 3, 4, 1, 69, 72, 94, 50, 82, 75, 1, 4),
(5, 49, 'Janine', 5, '', 1, 125, 50, 'Male', 0, 1, 2, 3, 4, 1, 99, 93, 150, 126, 126, 110, 1, 5),
(6, 65, 'Sabrina', 6, '', 1, 125, 55, 'Male', 0, 1, 2, 3, 4, 1, 90, 85, 147, 174, 193, 174, 1, 6),
(7, 78, 'Blaine', 7, '', 1, 125, 59, 'Male', 1, 1, 2, 3, 4, 1, 161, 122, 169, 167, 135, 135, 1, 7),
(8, 18, 'Blue', 8, '', 1, 125, 60, 'Male', 0, 1, 2, 3, 4, 1, 137, 130, 193, 152, 124, 124, 1, 8);

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE IF NOT EXISTS `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(32) NOT NULL,
  `desc` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=78 ;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `desc`) VALUES
(1, 'Pok&#233; Ball', 'A device for catching wild PokÃ©mon. It is thrown like a ball at the target. It is designed as a capsule system.'),
(2, 'Great Ball', 'A good, high-performance Ball that provides a higher PokÃ©mon catch rate than a standard PokÃ© Ball.'),
(3, 'Ultra Ball', 'An ultra-performance Ball that provides a higher PokÃ©mon catch rate than a Great Ball.'),
(5, 'Exp Share', 'An item to be held by a Pokemon. The holder gets a share of Exp. points without having to battle.'),
(7, 'Thunderstone', 'A peculiar stone that makes certain species of PokÃƒÂ©mon evolve. It has a thunderbolt pattern.'),
(8, 'Fire Stone', 'A peculiar stone that makes certain species of PokÃƒÂ©mon evolve. It is colored orange.'),
(9, 'Water Stone', 'A peculiar stone that makes certain species of PokÃƒÂ©mon evolve. It is a clear, light blue.'),
(10, 'Leaf Stone', 'A peculiar stone that makes certain species of PokÃƒÂ©mon evolve. It has a leaf pattern.'),
(11, 'Moon Stone', 'A peculiar stone that makes certain species of PokÃƒÂ©mon evolve. It is as black as the night sky.'),
(12, 'Sun Stone', 'A peculiar stone that makes certain species of PokÃƒÂ©mon evolve. It is as red as the sun.'),
(13, 'Shiny Stone', 'A peculiar stone that makes certain species of PokÃƒÂ©mon evolve. It shines with a dazzling light.'),
(14, 'Dusk Stone', 'A peculiar stone that makes certain species of PokÃƒÂ©mon evolve. It is as dark as dark can be.'),
(15, 'Dawn Stone', 'A peculiar stone that makes certain species of PokÃƒÂ©mon evolve. It sparkles like eyes.'),
(16, 'Everstone', 'An item to be held by a PokÃƒÂ©mon. The PokÃƒÂ©mon holding this peculiar stone is prevented from evolving.'),
(6, 'Amulet Coin', 'An item to be held by a PokÃ©mon. It doubles a battle''s prize money if the holding PokÃ©mon faints the enemy PokÃ©mon.'),
(4, 'Master Ball', 'The best Ball with the ultimate performance. It will catch any wild PokÃ©mon without fail.'),
(0, 'None', 'None');

-- --------------------------------------------------------

--
-- Table structure for table `kakashi`
--

CREATE TABLE IF NOT EXISTS `kakashi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `trainer` varchar(32) COLLATE latin1_general_ci DEFAULT NULL,
  `name` varchar(32) COLLATE latin1_general_ci DEFAULT NULL,
  `level` int(11) DEFAULT NULL,
  `move1` varchar(32) COLLATE latin1_general_ci DEFAULT NULL,
  `move2` varchar(32) COLLATE latin1_general_ci DEFAULT NULL,
  `move3` varchar(32) COLLATE latin1_general_ci DEFAULT NULL,
  `move4` varchar(32) COLLATE latin1_general_ci DEFAULT NULL,
  `gym` int(11) NOT NULL DEFAULT '2',
  `slot` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci AUTO_INCREMENT=144 ;

-- --------------------------------------------------------

--
-- Table structure for table `logins`
--

CREATE TABLE IF NOT EXISTS `logins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip` text COLLATE latin1_general_ci NOT NULL,
  `account` text COLLATE latin1_general_ci NOT NULL,
  `success` text COLLATE latin1_general_ci NOT NULL,
  `trap` text COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `lotto_logs`
--

CREATE TABLE IF NOT EXISTS `lotto_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `poke` text NOT NULL,
  `time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `lotto_poke`
--

CREATE TABLE IF NOT EXISTS `lotto_poke` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `pokedex_id` int(11) NOT NULL,
  `pokemon` varchar(255) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `machine1`
--

CREATE TABLE IF NOT EXISTS `machine1` (
  `mac_id` int(60) NOT NULL AUTO_INCREMENT,
  `pokedex_id` bigint(60) NOT NULL,
  `name` varchar(225) NOT NULL,
  `type_id` int(60) NOT NULL,
  `type_name` varchar(225) NOT NULL,
  `price` int(60) NOT NULL DEFAULT '20000',
  PRIMARY KEY (`mac_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `maps`
--

CREATE TABLE IF NOT EXISTS `maps` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `poke1` varchar(255) NOT NULL,
  `poke2` varchar(255) NOT NULL,
  `poke3` varchar(255) NOT NULL,
  `poke4` varchar(255) NOT NULL,
  `poke5` varchar(255) NOT NULL,
  `poke6` varchar(255) NOT NULL,
  `poke7` varchar(255) NOT NULL,
  `poke8` varchar(255) NOT NULL,
  `poke9` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;

--
-- Dumping data for table `maps`
--

INSERT INTO `maps` (`id`, `name`, `poke1`, `poke2`, `poke3`, `poke4`, `poke5`, `poke6`, `poke7`, `poke8`, `poke9`) VALUES
(1, 'Enchanted Forest', 'Caterpie', 'Weedle', 'Pidgey', 'Sentret', 'Spinarak', 'Wurmple', 'Taillow', 'Budew', 'Sewaddle'),
(2, 'Ghostly Cave', 'Golett', 'Gastly', 'Misdreavus', 'Sableye', 'Duskull', 'Drifloon', 'Spiritomb', 'Rotom', 'Yamask'),
(3, 'Volcano', 'Vulpix', 'Growlithe', 'Slugma', 'Torkoal', 'Numel', 'Darumaka', 'Heatmor', 'Pansear', 'Magby'),
(4, 'Old Shore', 'Corphish', 'Tentacool', 'Shellder', 'Seel', 'Chinchou', 'Wooper', 'Surskit', 'Carvanha', 'Tympole'),
(6, 'Powerplant', 'Mareep', 'Pichu', 'Elekid', 'Electrike', 'Plusle', 'Minun', 'Emolga', 'Joltik', 'Tynamo'),
(7, 'Mt.Classic', 'Mankey', 'Machop', 'Farfetch''d', 'Gligar', 'Aipom', 'Aron', 'Bonsly', 'Deerling', 'Rufflet'),
(8, 'Sandy Desert', 'Geodude', 'Onix', 'Cubone', 'Nosepass', 'Aron', 'Mawile', 'Trapinch', 'Shieldon', 'Drilbur'),
(9, 'SafariZone', '010', '013', '043', '167', '265', '290', '412', '531', '123');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `from` int(11) NOT NULL,
  `to` int(11) NOT NULL,
  `from_viewed` tinyint(1) NOT NULL DEFAULT '0',
  `to_viewed` tinyint(1) NOT NULL DEFAULT '0',
  `from_deleted` tinyint(1) NOT NULL DEFAULT '0',
  `to_deleted` tinyint(1) NOT NULL DEFAULT '0',
  `from_vdate` datetime DEFAULT NULL,
  `to_vdate` datetime DEFAULT NULL,
  `from_ddate` datetime DEFAULT NULL,
  `to_ddate` datetime DEFAULT NULL,
  `created` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `moves`
--

CREATE TABLE IF NOT EXISTS `moves` (
  `name` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `power` bigint(60) DEFAULT NULL,
  `accuracy` bigint(60) NOT NULL,
  `pp` bigint(60) NOT NULL,
  `effect` text NOT NULL,
  `probability` bigint(255) NOT NULL,
  `id` int(5) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

--
-- Dumping data for table `moves`
--

INSERT INTO `moves` (`name`, `type`, `category`, `power`, `accuracy`, `pp`, `effect`, `probability`, `id`) VALUES
('Tackle', 'Normal', 'Physical', 35, 95, 35, '', 0, 1),
('Hyper  Beam', 'Normal', 'Special', 150, 90, 5, 'User cannot move on the following turn.', 0, 2),
('Ice Punch', 'Ice', 'Physical', 75, 100, 15, 'May cause freezing.', 10, 3),
('DracoMeteor', 'Dragon', 'Physical', 150, 100, 100, '', 0, 5),
('BlastBurn', 'Fire', 'Physical', 150, 100, 5, '', 0, 6),
('Hydrocannon', 'Water', 'Physical', 150, 100, 5, '', 0, 7),
('Focus Punch', 'Fighting', 'Physical', 150, 100, 25, 'May cause flinching', 25, 4),
('Frenzy Plant', 'Grass', 'Physical', 150, 100, 5, '', 0, 8),
('Volt Tackle', 'Electric', 'Physical', 150, 100, 100, '', 0, 9),
('Aquatail', 'Water', 'Physical', 90, 100, 100, '', 0, 10),
('Boulder Hurdle', 'Rock', 'Physical', 150, 100, 5, 'May cause flinching', 45, 11);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE IF NOT EXISTS `news` (
  `newsid` int(11) NOT NULL AUTO_INCREMENT,
  `poster_id` int(99) NOT NULL,
  `poster_image` varchar(100) NOT NULL DEFAULT 'http://www.pokemonelite2000.com/sprites/bw/172.png',
  `poster_name` varchar(99) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `text` text,
  `dtime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`newsid`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`newsid`, `poster_id`, `poster_image`, `poster_name`, `title`, `text`, `dtime`) VALUES
(1, 1, 'http://www.pokemonelite2000.com/sprites/bw/172.png', 'ArmPitz', 'Welcome', '[b][color=red]Update[/color][/b]\n\nHIIII', '2015-02-26 04:17:48');

-- --------------------------------------------------------

--
-- Table structure for table `pokedex`
--

CREATE TABLE IF NOT EXISTS `pokedex` (
  `id` bigint(60) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `nickname` varchar(25) COLLATE latin1_general_ci NOT NULL,
  `attack` bigint(60) NOT NULL,
  `spattack` bigint(60) NOT NULL,
  `def` bigint(60) NOT NULL,
  `spdef` bigint(60) NOT NULL,
  `hp` bigint(60) NOT NULL,
  `speed` bigint(60) NOT NULL,
  `evolution` varchar(255) COLLATE latin1_general_ci DEFAULT 'none',
  `level` bigint(60) DEFAULT NULL,
  `type1` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `type2` varchar(255) COLLATE latin1_general_ci DEFAULT NULL,
  `exp` int(3) NOT NULL,
  `Description` text COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci AUTO_INCREMENT=1051 ;

--
-- Dumping data for table `pokedex`
--

INSERT INTO `pokedex` (`id`, `name`, `nickname`, `attack`, `spattack`, `def`, `spdef`, `hp`, `speed`, `evolution`, `level`, `type1`, `type2`, `exp`, `Description`) VALUES
(1, 'Bulbasaur', 'Bulbasaur', 49, 65, 49, 65, 45, 45, 'Ivysaur', 16, 'Grass', 'Poison', 64, 'For some time after its birth, it grows by gaining nourishment from the seed on its back.'),
(2, 'Ivysaur', 'Ivysaur', 62, 80, 63, 80, 60, 60, 'Venusaur', 32, 'Grass', 'Poison', 141, 'There is a bud on this POKÃ©MON''s back. To support its weight, IVYSAUR''s legs and trunk grow thick and strong. If it starts spending more time lying in the sunlight, it''s a sign that the bud will bloom into a large flower soon.'),
(3, 'Venusaur', 'Venusaur', 82, 100, 83, 100, 80, 80, 'Venusaur', 32, 'Grass', 'Poison', 208, 'There is a large flower on VENUSAUR''s back. The flower is said to take on vivid colors if it gets plenty of nutrition and sunlight. The flower''s aroma soothes the emotions of people.'),
(4, 'Charmander', 'Charmander', 52, 60, 43, 50, 39, 65, 'Charmeleon', 16, 'Fire', NULL, 65, 'The flame that burns at the tip of its tail is an indication of its emotions. The flame wavers when CHARMANDER is enjoying itself. If the POKÃ©MON becomes enraged, the flame burns fiercely.'),
(5, 'Charmeleon', 'Charmeleon', 64, 80, 58, 65, 58, 80, 'Charizard', 36, 'Fire', NULL, 142, 'CHARMELEON mercilessly destroys its foes using its sharp claws. If it encounters a strong foe, it turns aggressive. In this excited state, the flame at the tip of its tail flares with a bluish white color.\r\n'),
(6, 'Charizard', 'Charizard', 84, 109, 78, 85, 78, 100, 'Charizard', 36, 'Fire', 'Flying', 209, 'CHARIZARD flies around the sky in search of powerful opponents. It breathes fire of such great heat that it melts anything. However, it never turns its fiery breath on any opponent weaker than itself.\r\n'),
(7, 'Squirtle', 'Squirtle', 48, 50, 65, 64, 44, 43, 'Wartortle', 16, 'Water', NULL, 66, ''),
(8, 'Wartortle', 'Wartortle', 63, 65, 80, 80, 59, 58, 'Blastoise', 32, 'Water', NULL, 143, ''),
(9, 'Blastoise', 'Blastoise', 83, 85, 100, 105, 79, 78, 'Blastoise', 32, 'Water', NULL, 210, ''),
(10, 'Caterpie', 'Caterpie', 30, 20, 35, 20, 45, 45, 'Metapod', 7, 'Bug', NULL, 53, ''),
(11, 'Metapod', 'Metapod', 20, 25, 55, 25, 50, 30, 'Butterfree', 12, 'Bug', NULL, 72, ''),
(12, 'Butterfree', 'Butterfree', 45, 80, 50, 80, 60, 70, 'Butterfree', 12, 'Bug', 'Flying', 160, ''),
(13, 'Weedle', 'Weedle', 35, 20, 30, 20, 40, 50, 'Kakuna', 7, 'Bug', 'Poison', 52, ''),
(14, 'Kakuna', 'Kakuna', 25, 25, 50, 25, 45, 35, 'Beedrill', 12, 'Bug', 'Poison', 71, ''),
(15, 'Beedrill', 'Beedrill', 80, 45, 40, 80, 65, 75, 'Beedrill', 12, 'Bug', 'Poison', 159, ''),
(16, 'Pidgey', 'Pidgey', 45, 35, 40, 35, 40, 56, 'Pidgeotto', 18, 'Normal', 'Flying', 55, ''),
(17, 'Pidgeotto', 'Pidgeotto', 60, 50, 55, 50, 63, 71, 'Pidgeot', 36, 'Normal', 'Flying', 113, ''),
(18, 'Pidgeot', 'Pidgeot', 80, 70, 75, 70, 83, 91, 'Pidgeot', 36, 'Normal', 'Flying', 172, ''),
(19, 'Rattata', 'Rattata', 56, 25, 35, 35, 30, 72, 'Raticate', 20, 'Normal', NULL, 57, ''),
(20, 'Raticate', 'Raticate', 81, 50, 60, 70, 55, 97, 'Raticate', 20, 'Normal', NULL, 116, ''),
(21, 'Spearow', 'Spearow', 60, 31, 30, 31, 40, 70, 'Fearow', 20, 'Normal', 'Flying', 58, ''),
(22, 'Fearow', 'Fearow', 90, 61, 65, 61, 65, 100, 'Fearow', 20, 'Normal', 'Flying', 162, ''),
(23, 'Ekans', 'Ekans', 60, 40, 44, 54, 35, 55, 'Arbok', 22, 'Poison', NULL, 62, ''),
(24, 'Arbok', 'Arbok', 85, 65, 69, 79, 60, 80, 'Arbok', 22, 'Poison', NULL, 147, ''),
(25, 'Pikachu', 'Pikachu', 55, 50, 30, 40, 35, 90, 'Raichu', 45, 'Electric', NULL, 82, ''),
(26, 'Raichu', 'Raichu', 90, 90, 55, 80, 60, 100, 'Raichu', 45, 'Electric', NULL, 122, ''),
(27, 'Sandshrew', 'Sandshrew', 75, 20, 85, 30, 50, 40, 'Sandslash', 22, 'Ground', NULL, 93, ''),
(28, 'Sandslash', 'Sandslash', 100, 45, 110, 55, 75, 65, 'Sandslash', 22, 'Ground', NULL, 163, ''),
(29, 'NidoranF', 'NidoranF', 47, 40, 52, 40, 55, 41, 'Nidorina', 18, 'Poison', NULL, 59, ''),
(30, 'Nidorina', 'Nidorina', 62, 55, 67, 55, 70, 56, 'Nidoqueen', 45, 'Poison', NULL, 117, ''),
(31, 'Nidoqueen', 'Nidoqueen', 82, 75, 87, 85, 90, 76, 'Nidoqueen', 45, 'Poison', 'Ground', 194, ''),
(32, 'NidoranM', 'NidoranM', 57, 40, 40, 40, 46, 50, 'Nidorino', 18, 'Poison', NULL, 60, ''),
(33, 'Nidorino', 'Nidorino', 72, 55, 57, 55, 61, 65, 'Nidoking', 45, 'Poison', NULL, 118, ''),
(34, 'Nidoking', 'Nidoking', 92, 85, 77, 75, 81, 85, 'Nidoking', 45, 'Poison', 'Ground', 195, ''),
(35, 'Clefairy', 'Clefairy', 45, 60, 48, 65, 70, 35, 'Clefable', 45, 'Normal', NULL, 68, ''),
(36, 'Clefable', 'Clefable', 70, 85, 73, 90, 95, 60, 'Clefable', 45, 'Normal', NULL, 129, ''),
(37, 'Vulpix', 'Vulpix', 41, 50, 40, 65, 38, 65, 'Ninetales', 45, 'Fire', NULL, 63, ''),
(38, 'Ninetales', 'Ninetales', 76, 81, 75, 100, 73, 100, 'Ninetales', 45, 'Fire', NULL, 178, ''),
(39, 'Jigglypuff', 'Jigglypuff', 45, 45, 20, 25, 115, 20, 'Wigglytuff', 45, 'Normal', NULL, 76, ''),
(40, 'Wigglytuff', 'Wigglytuff', 70, 75, 45, 50, 140, 45, 'Wigglytuff', 45, 'Normal', NULL, 109, ''),
(41, 'Zubat', 'Zubat', 45, 30, 35, 40, 40, 55, 'Golbat', 22, 'Poison', 'Flying', 54, ''),
(42, 'Golbat', 'Golbat', 80, 65, 70, 75, 75, 90, 'Golbat', 22, 'Poison', 'Flying', 171, ''),
(43, 'Oddish', 'Oddish', 50, 75, 55, 65, 45, 30, 'Gloom', 26, 'Grass', 'Poison', 78, ''),
(44, 'Gloom', 'Gloom', 65, 85, 70, 75, 60, 40, 'Vileplume', 45, 'Grass', 'Poison', 132, ''),
(45, 'Vileplume', 'Vileplume', 80, 100, 85, 90, 75, 50, 'Vileplume', 45, 'Grass', 'Poison', 184, ''),
(46, 'Paras', 'Paras', 70, 45, 55, 55, 35, 25, 'Parasect', 24, 'Bug', 'Grass', 70, ''),
(47, 'Parasect', 'Parasect', 95, 60, 80, 80, 60, 30, 'Parasect', 24, 'Bug', 'Grass', 128, ''),
(48, 'Venonat', 'Venonat', 55, 40, 50, 55, 60, 45, 'Venomoth', 31, 'Bug', 'Poison', 75, ''),
(49, 'Venomoth', 'Venomoth', 65, 90, 60, 75, 70, 90, 'Venomoth', 31, 'Bug', 'Poison', 138, ''),
(50, 'Diglett', 'Diglett', 55, 35, 25, 45, 10, 95, 'Dugtrio', 29, 'Ground', NULL, 81, ''),
(51, 'Dugtrio', 'Dugtrio', 80, 50, 50, 70, 35, 120, 'Dugtrio', 29, 'Ground', NULL, 153, ''),
(52, 'Meowth', 'Meowth', 45, 40, 35, 40, 40, 90, 'Persian', 28, 'Normal', NULL, 69, ''),
(53, 'Persian', 'Persian', 70, 65, 60, 65, 65, 115, 'Persian', 28, 'Normal', NULL, 148, ''),
(54, 'Psyduck', 'Psyduck', 52, 65, 48, 50, 50, 55, 'Golduck', 33, 'Water', NULL, 80, ''),
(55, 'Golduck', 'Golduck', 82, 95, 78, 80, 80, 85, 'Golduck', 33, 'Water', NULL, 174, ''),
(56, 'Mankey', 'Mankey', 80, 35, 35, 45, 40, 70, 'Primeape', 28, 'Fighting', NULL, 74, ''),
(57, 'Primeape', 'Primeape', 105, 60, 60, 70, 65, 95, 'Primeape', 28, 'Fighting', NULL, 149, ''),
(58, 'Growlithe', 'Growlithe', 70, 70, 45, 50, 55, 60, 'Arcanine', 45, 'Fire', NULL, 91, ''),
(59, 'Arcanine', 'Arcanine', 110, 100, 80, 80, 90, 95, 'Arcanine', 45, 'Fire', NULL, 213, ''),
(60, 'Poliwag', 'Poliwag', 50, 40, 40, 40, 40, 90, 'Poliwhirl', 25, 'Water', NULL, 77, ''),
(61, 'Poliwhirl', 'Poliwhirl', 65, 50, 65, 50, 65, 90, 'Poliwrath', 45, 'Water', NULL, 131, ''),
(62, 'Poliwrath', 'Poliwrath', 85, 70, 95, 90, 90, 70, 'Poliwrath', 45, 'Water', 'Fighting', 185, ''),
(63, 'Abra', 'Abra', 20, 105, 15, 55, 25, 90, 'Kadabra', 18, 'Psychic', NULL, 75, ''),
(64, 'Kadabra', 'Kadabra', 35, 120, 30, 70, 40, 105, 'Alakazam', 45, 'Psychic', NULL, 145, ''),
(65, 'Alakazam', 'Alakazam', 50, 135, 45, 85, 55, 120, 'Alakazam', 45, 'Psychic', NULL, 186, ''),
(66, 'Machop', 'Machop', 80, 35, 50, 35, 70, 35, 'Machoke', 18, 'Fighting', NULL, 75, ''),
(67, 'Machoke', 'Machoke', 100, 50, 70, 60, 80, 45, 'Machamp', 45, 'Fighting', NULL, 146, ''),
(68, 'Machamp', 'Machamp', 130, 65, 80, 85, 90, 55, 'Machamp', 45, 'Fighting', NULL, 193, ''),
(69, 'Bellsprout', 'Bellsprout', 75, 70, 35, 30, 50, 40, 'Weepinbell', 21, 'Grass', 'Poison', 84, ''),
(70, 'Weepinbell', 'Weepinbell', 90, 85, 50, 45, 65, 55, 'Victreebel', 45, 'Grass', 'Poison', 151, ''),
(71, 'Victreebel', 'Victreebel', 105, 100, 65, 60, 80, 70, 'Victreebel', 45, 'Grass', 'Poison', 191, ''),
(72, 'Tentacool', 'Tentacool', 40, 50, 35, 100, 40, 70, 'Tentacruel', 30, 'Water', 'Poison', 105, ''),
(73, 'Tentacruel', 'Tentacruel', 70, 80, 65, 120, 80, 100, 'Tentacruel', 30, 'Water', 'Poison', 205, ''),
(74, 'Geodude', 'Geodude', 80, 30, 100, 30, 40, 20, 'Graveler', 25, 'Rock', 'Ground', 73, ''),
(75, 'Graveler', 'Graveler', 95, 45, 115, 45, 55, 35, 'Golem', 45, 'Rock', 'Ground', 134, ''),
(76, 'Golem', 'Golem', 110, 55, 130, 65, 80, 45, 'Golem', 45, 'Rock', 'Ground', 177, ''),
(77, 'Ponyta', 'Ponyta', 85, 65, 55, 65, 50, 90, 'Rapidash', 40, 'Fire', NULL, 152, ''),
(78, 'Rapidash', 'Rapidash', 100, 80, 70, 80, 65, 105, 'Rapidash', 40, 'Fire', NULL, 192, ''),
(79, 'Slowpoke', 'Slowpoke', 65, 40, 65, 40, 90, 15, 'Slowbro', 37, 'Water', 'Psychic', 99, ''),
(80, 'Slowbro', 'Slowbro', 75, 100, 110, 80, 95, 30, 'Slowking', 45, 'Water', 'Psychic', 164, ''),
(81, 'Magnemite', 'Magnemite', 35, 95, 70, 55, 25, 45, 'Magneton', 30, 'Electric', 'Steel', 89, ''),
(82, 'Magneton', 'Magneton', 60, 120, 95, 70, 50, 70, 'Magnezone', 45, 'Electric', 'Steel', 161, ''),
(83, 'Farfetch''d', 'Farfetch''d', 65, 58, 55, 62, 52, 60, 'Farfetch''d', 1, 'Normal', 'Flying', 94, ''),
(84, 'Doduo', 'Doduo', 85, 35, 45, 35, 35, 75, 'Dodrio', 45, 'Normal', 'Flying', 96, ''),
(85, 'Dodrio', 'Dodrio', 110, 60, 70, 60, 60, 100, 'Dodrio', 45, 'Normal', 'Flying', 158, ''),
(86, 'Seel', 'Seel', 45, 45, 55, 70, 65, 45, 'Dewgong', 40, 'Water', NULL, 100, ''),
(87, 'Dewgong', 'Dewgong', 70, 70, 80, 95, 90, 70, 'Dewgong', 40, 'Water', 'Ice', 176, ''),
(88, 'Grimer', 'Grimer', 80, 40, 50, 50, 80, 25, 'Muk', 35, 'Poison', NULL, 90, ''),
(89, 'Muk', 'Muk', 105, 65, 75, 100, 105, 50, 'Muk', 35, 'Poison', NULL, 157, ''),
(90, 'Shellder', 'Shellder', 65, 45, 100, 25, 30, 40, 'Cloyster', 45, 'Water', NULL, 97, ''),
(91, 'Cloyster', 'Cloyster', 95, 85, 180, 45, 50, 70, 'Cloyster', 45, 'Water', 'Ice', 203, ''),
(92, 'Gastly', 'Gastly', 35, 100, 30, 35, 30, 80, 'Haunter', 25, 'Ghost', 'Poison', 95, ''),
(93, 'Haunter', 'Haunter', 50, 115, 45, 55, 45, 95, 'Gengar', 45, 'Ghost', 'Poison', 126, ''),
(94, 'Gengar', 'Gengar', 65, 130, 60, 75, 60, 110, 'Gengar', 45, 'Ghost', 'Poison', 190, ''),
(95, 'Onix', 'Onix', 45, 30, 160, 45, 35, 70, 'Steelix', 45, 'Rock', 'Ground', 108, ''),
(96, 'Drowzee', 'Drowzee', 48, 43, 45, 90, 60, 42, 'Hypno', 26, 'Psychic', NULL, 102, ''),
(97, 'Hypno', 'Hypno', 73, 73, 70, 115, 85, 67, 'Hypno', 26, 'Psychic', NULL, 165, ''),
(98, 'Krabby', 'Krabby', 105, 25, 90, 25, 30, 50, 'Kingler', 21, 'Water', NULL, 115, ''),
(99, 'Kingler', 'Kingler', 130, 50, 115, 50, 55, 75, 'Kingler', 21, 'Water', NULL, 206, ''),
(100, 'Voltorb', 'Voltorb', 30, 55, 50, 55, 40, 100, 'Electrode', 30, 'Electric', NULL, 103, ''),
(101, 'Electrode', 'Electrode', 50, 80, 70, 80, 60, 140, 'Electrode', 30, 'Electric', NULL, 150, ''),
(102, 'Exeggcute', 'Exeggcute', 40, 60, 80, 45, 60, 40, NULL, NULL, 'Grass', 'Psychic', 98, ''),
(103, 'Exeggutor', 'Exeggutor', 95, 125, 85, 65, 95, 55, NULL, NULL, 'Grass', 'Psychic', 212, ''),
(104, 'Cubone', 'Cubone', 50, 40, 95, 50, 50, 35, NULL, NULL, 'Ground', NULL, 87, ''),
(105, 'Marowak', 'Marowak', 80, 50, 110, 80, 60, 45, NULL, NULL, 'Ground', NULL, 124, ''),
(106, 'Hitmonlee', 'Hitmonlee', 120, 35, 53, 110, 50, 87, NULL, NULL, 'Fighting', NULL, 139, ''),
(107, 'Hitmonchan', 'Hitmonchan', 105, 35, 79, 110, 50, 76, NULL, NULL, 'Fighting', NULL, 140, ''),
(108, 'Lickitung', 'Lickitung', 55, 60, 75, 75, 90, 30, NULL, NULL, 'Normal', NULL, 127, ''),
(109, 'Koffing', 'Koffing', 65, 60, 95, 45, 40, 35, NULL, NULL, 'Poison', NULL, 114, ''),
(110, 'Weezing', 'Weezing', 90, 85, 120, 70, 65, 60, NULL, NULL, 'Poison', NULL, 173, ''),
(111, 'Rhyhorn', 'Rhyhorn', 85, 30, 95, 30, 80, 25, NULL, NULL, 'Ground', 'Rock', 135, ''),
(112, 'Rhydon', 'Rhydon', 130, 45, 120, 45, 105, 40, NULL, NULL, 'Ground', 'Rock', 204, ''),
(113, 'Chansey', 'Chansey', 5, 35, 5, 105, 250, 50, NULL, NULL, 'Normal', NULL, 255, ''),
(114, 'Tangela', 'Tangela', 55, 100, 115, 40, 65, 60, NULL, NULL, 'Grass', NULL, 166, ''),
(115, 'Kangaskhan', 'Kangaskhan', 95, 40, 80, 80, 105, 90, NULL, NULL, 'Normal', NULL, 175, ''),
(116, 'Horsea', 'Horsea', 40, 70, 70, 25, 30, 60, NULL, NULL, 'Water', NULL, 83, ''),
(117, 'Seadra', 'Seadra', 65, 95, 95, 45, 55, 85, NULL, NULL, 'Water', NULL, 155, ''),
(118, 'Goldeen', 'Goldeen', 67, 35, 60, 50, 45, 63, NULL, NULL, 'Water', NULL, 111, ''),
(119, 'Seaking', 'Seaking', 92, 65, 65, 80, 80, 68, NULL, NULL, 'Water', NULL, 170, ''),
(120, 'Staryu', 'Staryu', 45, 70, 55, 55, 30, 85, NULL, NULL, 'Water', NULL, 106, ''),
(121, 'Starmie', 'Starmie', 75, 100, 85, 85, 60, 115, NULL, NULL, 'Water', 'Psychic', 207, ''),
(122, 'Mr. Mime', 'Mr. Mime', 45, 100, 65, 120, 40, 90, NULL, NULL, 'Psychic', NULL, 136, ''),
(123, 'Scyther', 'Scyther', 110, 55, 80, 80, 70, 105, NULL, NULL, 'Bug', 'Flying', 187, ''),
(124, 'Jynx', 'Jynx', 50, 115, 35, 95, 65, 95, NULL, NULL, 'Ice', 'Psychic', 137, ''),
(125, 'Electabuzz', 'Electabuzz', 83, 95, 57, 85, 65, 105, NULL, NULL, 'Electric', NULL, 156, ''),
(126, 'Magmar', 'Magmar', 95, 100, 57, 85, 65, 93, NULL, NULL, 'Fire', NULL, 167, ''),
(127, 'Pinsir', 'Pinsir', 125, 55, 100, 70, 65, 85, NULL, NULL, 'Bug', NULL, 200, ''),
(128, 'Tauros', 'Tauros', 100, 40, 95, 70, 75, 110, NULL, NULL, 'Normal', NULL, 211, ''),
(129, 'Magikarp', 'Magikarp', 10, 15, 55, 20, 20, 80, 'Gyarados', 20, 'Water', NULL, 20, ''),
(130, 'Gyarados', 'Gyarados', 125, 60, 79, 100, 95, 81, NULL, NULL, 'Water', 'Flying', 214, ''),
(131, 'Lapras', 'Lapras', 85, 85, 80, 95, 130, 60, NULL, NULL, 'Water', 'Ice', 219, ''),
(132, 'Ditto', 'Ditto', 48, 48, 48, 48, 48, 48, NULL, NULL, 'Normal', NULL, 61, ''),
(133, 'Eevee', 'Eevee', 55, 45, 50, 65, 55, 55, NULL, NULL, 'Normal', NULL, 92, ''),
(134, 'Vaporeon', 'Vaporeon', 65, 110, 60, 95, 130, 65, NULL, NULL, 'Water', NULL, 196, ''),
(135, 'Jolteon', 'Jolteon', 65, 110, 60, 95, 65, 130, NULL, NULL, 'Electric', NULL, 197, ''),
(136, 'Flareon', 'Flareon', 130, 95, 60, 110, 65, 65, NULL, NULL, 'Fire', NULL, 198, ''),
(137, 'Porygon', 'Porygon', 60, 85, 70, 75, 65, 40, NULL, NULL, 'Normal', NULL, 130, ''),
(138, 'Omanyte', 'Omanyte', 40, 90, 100, 55, 35, 35, NULL, NULL, 'Rock', 'Water', 99, ''),
(139, 'Omastar', 'Omastar', 60, 115, 125, 70, 70, 55, NULL, NULL, 'Rock', 'Water', 199, ''),
(140, 'Kabuto', 'Kabuto', 80, 55, 90, 45, 30, 55, NULL, NULL, 'Rock', 'Water', 99, ''),
(141, 'Kabutops', 'Kabutops', 115, 65, 105, 70, 60, 80, NULL, NULL, 'Rock', 'Water', 199, ''),
(142, 'Aerodactyl', 'Aerodactyl', 105, 60, 65, 75, 80, 130, NULL, NULL, 'Rock', 'Flying', 202, ''),
(143, 'Snorlax', 'Snorlax', 110, 65, 65, 110, 160, 30, NULL, NULL, 'Normal', NULL, 154, ''),
(144, 'Articuno', 'Articuno', 85, 95, 100, 125, 90, 85, NULL, NULL, 'Ice', 'Flying', 215, ''),
(145, 'Zapdos', 'Zapdos', 90, 125, 85, 90, 90, 100, NULL, NULL, 'Electric', 'Flying', 216, ''),
(146, 'Moltres', 'Moltres', 100, 125, 90, 85, 90, 90, 'NULL', 0, 'Fire', 'Flying', 217, ''),
(147, 'Dratini', 'Dratini', 64, 50, 45, 50, 41, 50, NULL, NULL, 'Dragon', NULL, 67, ''),
(148, 'Dragonair', 'Dragonair', 84, 70, 65, 70, 61, 70, NULL, NULL, 'Dragon', NULL, 144, ''),
(149, 'Dragonite', 'Dragonite', 134, 100, 95, 100, 91, 80, NULL, NULL, 'Dragon', 'Flying', 218, ''),
(150, 'Mewtwo', 'Mewtwo', 110, 154, 90, 90, 106, 130, NULL, NULL, 'Psychic', NULL, 220, ''),
(151, 'Mew', 'Mew', 100, 100, 100, 100, 100, 100, NULL, NULL, 'Psychic', NULL, 64, ''),
(152, 'Chikorita', 'Chikorita', 49, 49, 65, 65, 45, 45, NULL, NULL, 'Grass', NULL, 64, ''),
(153, 'Bayleef', 'Bayleef', 62, 63, 80, 80, 60, 60, NULL, NULL, 'Grass', NULL, 141, ''),
(154, 'Meganium', 'Meganium', 82, 83, 100, 100, 80, 80, NULL, NULL, 'Grass', NULL, 208, ''),
(155, 'Cyndaquil', 'Cyndaquil', 52, 60, 43, 50, 39, 65, NULL, NULL, 'Fire', NULL, 65, ''),
(156, 'Quilava', 'Quilava', 64, 80, 58, 65, 58, 80, NULL, NULL, 'Fire', NULL, 142, ''),
(157, 'Typhlosion', 'Typhlosion', 84, 109, 78, 85, 78, 100, NULL, NULL, 'Fire', NULL, 209, ''),
(158, 'Totodile', 'Totodile', 65, 44, 64, 48, 50, 43, NULL, NULL, 'Water', NULL, 66, ''),
(159, 'Croconaw', 'Croconaw', 80, 59, 80, 63, 65, 58, NULL, NULL, 'Water', NULL, 143, ''),
(160, 'Feraligatr', 'Feraligatr', 105, 79, 100, 83, 85, 78, NULL, NULL, 'Water', NULL, 210, ''),
(161, 'Sentret', 'Sentret', 46, 35, 34, 45, 35, 20, NULL, NULL, 'Normal', NULL, 57, ''),
(162, 'Furret', 'Furret', 76, 45, 64, 55, 85, 90, NULL, NULL, 'Normal', NULL, 116, ''),
(163, 'Hoothoot', 'Hoothoot', 30, 36, 30, 56, 60, 50, NULL, NULL, 'Normal', 'Flying', 58, ''),
(164, 'Noctowl', 'Noctowl', 50, 76, 50, 96, 100, 70, NULL, NULL, 'Normal', 'Flying', 162, ''),
(165, 'Ledyba', 'Ledyba', 20, 40, 30, 80, 40, 55, NULL, NULL, 'Bug', 'Flying', 54, ''),
(166, 'Ledian', 'Ledian', 35, 55, 50, 110, 55, 85, NULL, NULL, 'Bug', 'Flying', 134, ''),
(167, 'Spinarak', 'Spinarak', 60, 40, 40, 40, 40, 30, NULL, NULL, 'Bug', 'Poison', 54, ''),
(168, 'Ariados', 'Ariados', 90, 60, 70, 60, 70, 40, NULL, NULL, 'Bug', 'Poison', 134, ''),
(169, 'Crobat', 'Crobat', 90, 70, 80, 80, 85, 130, NULL, NULL, 'Poison', 'Flying', 204, ''),
(170, 'Chinchou', 'Chinchou', 38, 56, 38, 56, 75, 67, NULL, NULL, 'Water', 'Electric', 90, ''),
(171, 'Lanturn', 'Lanturn', 58, 76, 58, 76, 125, 67, NULL, NULL, 'Water', 'Electric', 156, ''),
(172, 'Pichu', 'Pichu', 40, 35, 15, 35, 20, 60, NULL, NULL, 'Electric', NULL, 42, ''),
(173, 'Cleffa', 'Cleffa', 25, 45, 28, 55, 50, 15, NULL, NULL, 'Normal', NULL, 37, ''),
(174, 'Igglybuff', 'Igglybuff', 30, 40, 15, 20, 90, 15, NULL, NULL, 'Normal', NULL, 39, ''),
(175, 'Togepi', 'Togepi', 20, 40, 65, 65, 35, 20, NULL, NULL, 'Normal', NULL, 74, ''),
(176, 'Togetic', 'Togetic', 40, 80, 85, 105, 55, 40, NULL, NULL, 'Normal', 'Flying', 114, ''),
(177, 'Natu', 'Natu', 50, 70, 45, 45, 40, 70, NULL, NULL, 'Psychic', 'Flying', 73, ''),
(178, 'Xatu', 'Xatu', 75, 95, 70, 70, 65, 95, NULL, NULL, 'Psychic', 'Flying', 171, ''),
(179, 'Mareep', 'Mareep', 40, 65, 40, 45, 55, 35, NULL, NULL, 'Electric', NULL, 59, ''),
(180, 'Flaaffy', 'Flaaffy', 55, 80, 55, 60, 70, 45, NULL, NULL, 'Electric', NULL, 117, ''),
(181, 'Ampharos', 'Ampharos', 75, 115, 75, 90, 90, 55, NULL, NULL, 'Electric', NULL, 194, ''),
(182, 'Bellossom', 'Bellossom', 80, 90, 85, 100, 75, 50, NULL, NULL, 'Grass', NULL, 184, ''),
(183, 'Marill', 'Marill', 20, 20, 50, 50, 70, 40, NULL, NULL, 'Water', NULL, 58, ''),
(184, 'Azumarill', 'Azumarill', 50, 50, 80, 80, 100, 50, NULL, NULL, 'Water', NULL, 153, ''),
(185, 'Sudowoodo', 'Sudowoodo', 100, 30, 115, 65, 70, 30, NULL, NULL, 'Rock', NULL, 135, ''),
(186, 'Politoed', 'Politoed', 75, 90, 75, 100, 90, 70, NULL, NULL, 'Water', NULL, 185, ''),
(187, 'Hoppip', 'Hoppip', 35, 35, 40, 55, 35, 50, NULL, NULL, 'Grass', 'Flying', 74, ''),
(188, 'Skiploom', 'Skiploom', 45, 45, 50, 65, 55, 80, NULL, NULL, 'Grass', 'Flying', 136, ''),
(189, 'Jumpluff', 'Jumpluff', 55, 55, 70, 85, 75, 110, NULL, NULL, 'Grass', 'Flying', 176, ''),
(190, 'Aipom', 'Aipom', 70, 40, 55, 55, 55, 85, NULL, NULL, 'Normal', NULL, 94, ''),
(191, 'Sunkern', 'Sunkern', 30, 30, 30, 30, 30, 30, NULL, NULL, 'Grass', NULL, 52, ''),
(192, 'Sunflora', 'Sunflora', 75, 105, 55, 85, 75, 30, NULL, NULL, 'Grass', NULL, 146, ''),
(193, 'Yanma', 'Yanma', 65, 75, 45, 45, 65, 95, NULL, NULL, 'Bug', 'Flying', 147, ''),
(194, 'Wooper', 'Wooper', 45, 25, 45, 25, 55, 15, NULL, NULL, 'Water', 'Ground', 52, ''),
(195, 'Quagsire', 'Quagsire', 85, 65, 85, 65, 95, 35, NULL, NULL, 'Water', 'Ground', 137, ''),
(196, 'Espeon', 'Espeon', 65, 130, 60, 95, 65, 110, NULL, NULL, 'Psychic', NULL, 197, ''),
(197, 'Umbreon', 'Umbreon', 65, 60, 110, 130, 95, 65, NULL, NULL, 'Dark', NULL, 197, ''),
(198, 'Murkrow', 'Murkrow', 85, 85, 42, 42, 60, 91, NULL, NULL, 'Dark', 'Flying', 107, ''),
(199, 'Slowking', 'Slowking', 75, 100, 80, 110, 95, 30, NULL, NULL, 'Water', 'Psychic', 164, ''),
(200, 'Misdreavus', 'Misdreavus', 60, 85, 60, 85, 60, 85, NULL, NULL, 'Ghost', NULL, 147, ''),
(201, 'Unown', 'Unown', 72, 72, 48, 48, 48, 48, NULL, NULL, 'Psychic', NULL, 61, ''),
(202, 'Wobbuffet', 'Wobbuffet', 33, 33, 58, 58, 190, 33, NULL, NULL, 'Psychic', NULL, 177, ''),
(203, 'Girafarig', 'Girafarig', 80, 90, 65, 65, 70, 85, NULL, NULL, 'Normal', 'Psychic', 149, ''),
(204, 'Pineco', 'Pineco', 65, 35, 90, 35, 50, 15, NULL, NULL, 'Bug', NULL, 60, ''),
(205, 'Forretress', 'Forretress', 90, 60, 140, 60, 75, 40, NULL, NULL, 'Bug', 'Steel', 118, ''),
(206, 'Dunsparce', 'Dunsparce', 70, 65, 70, 65, 100, 45, NULL, NULL, 'Normal', NULL, 125, ''),
(207, 'Gligar', 'Gligar', 75, 35, 105, 65, 65, 85, NULL, NULL, 'Ground', 'Flying', 108, ''),
(208, 'Steelix', 'Steelix', 85, 55, 200, 65, 75, 30, NULL, NULL, 'Steel', 'Ground', 196, ''),
(209, 'Snubbull', 'Snubbull', 80, 40, 50, 40, 60, 30, NULL, NULL, 'Normal', NULL, 63, ''),
(210, 'Granbull', 'Granbull', 120, 60, 75, 60, 90, 45, NULL, NULL, 'Normal', NULL, 178, ''),
(211, 'Qwilfish', 'Qwilfish', 95, 55, 75, 55, 65, 85, NULL, NULL, 'Water', 'Poison', 100, ''),
(212, 'Scizor', 'Scizor', 130, 55, 100, 80, 70, 65, NULL, NULL, 'Bug', 'Steel', 200, ''),
(213, 'Shuckle', 'Shuckle', 10, 10, 230, 230, 20, 5, NULL, NULL, 'Bug', 'Rock', 80, ''),
(214, 'Heracross', 'Heracross', 125, 40, 75, 95, 80, 85, NULL, NULL, 'Bug', 'Fighting', 200, ''),
(215, 'Sneasel', 'Sneasel', 95, 35, 55, 75, 55, 115, NULL, NULL, 'Dark', 'Ice', 132, ''),
(216, 'Teddiursa', 'Teddiursa', 80, 50, 50, 50, 60, 40, NULL, NULL, 'Normal', NULL, 124, ''),
(217, 'Ursaring', 'Ursaring', 130, 75, 75, 75, 90, 55, NULL, NULL, 'Normal', NULL, 189, ''),
(218, 'Slugma', 'Slugma', 40, 70, 40, 40, 40, 20, NULL, NULL, 'Fire', NULL, 78, ''),
(219, 'Magcargo', 'Magcargo', 50, 80, 120, 80, 50, 30, NULL, NULL, 'Fire', 'Rock', 154, ''),
(220, 'Swinub', 'Swinub', 50, 30, 40, 30, 50, 50, NULL, NULL, 'Ice', 'Ground', 78, ''),
(221, 'Piloswine', 'Piloswine', 100, 60, 80, 60, 100, 50, NULL, NULL, 'Ice', 'Ground', 160, ''),
(222, 'Corsola', 'Corsola', 55, 65, 85, 85, 55, 35, NULL, NULL, 'Water', 'Rock', 113, ''),
(223, 'Remoraid', 'Remoraid', 65, 65, 35, 35, 35, 65, NULL, NULL, 'Water', NULL, 78, ''),
(224, 'Octillery', 'Octillery', 105, 105, 75, 75, 75, 45, NULL, NULL, 'Water', NULL, 164, ''),
(225, 'Delibird', 'Delibird', 55, 65, 45, 45, 45, 75, NULL, NULL, 'Ice', 'Flying', 183, ''),
(226, 'Mantine', 'Mantine', 40, 80, 70, 140, 65, 70, NULL, NULL, 'Water', 'Flying', 168, ''),
(227, 'Skarmory', 'Skarmory', 80, 40, 140, 70, 65, 70, NULL, NULL, 'Steel', 'Flying', 168, ''),
(228, 'Houndour', 'Houndour', 60, 80, 30, 50, 45, 65, NULL, NULL, 'Dark', 'Fire', 114, ''),
(229, 'Houndoom', 'Houndoom', 90, 110, 50, 80, 75, 95, NULL, NULL, 'Dark', 'Fire', 204, ''),
(230, 'Kingdra', 'Kingdra', 95, 95, 95, 95, 75, 85, NULL, NULL, 'Water', 'Dragon', 207, ''),
(231, 'Phanpy', 'Phanpy', 60, 40, 60, 40, 90, 40, NULL, NULL, 'Ground', NULL, 124, ''),
(232, 'Donphan', 'Donphan', 120, 60, 120, 60, 90, 50, NULL, NULL, 'Ground', NULL, 189, ''),
(233, 'Porygon2', 'Porygon2', 80, 105, 90, 95, 85, 60, NULL, NULL, 'Normal', NULL, 180, ''),
(234, 'Stantler', 'Stantler', 95, 85, 62, 65, 73, 85, NULL, NULL, 'Normal', NULL, 165, ''),
(235, 'Smeargle', 'Smeargle', 20, 20, 35, 45, 55, 75, NULL, NULL, 'Normal', NULL, 106, ''),
(236, 'Tyrogue', 'Tyrogue', 35, 35, 35, 35, 35, 35, NULL, NULL, 'Fighting', NULL, 91, ''),
(237, 'Hitmontop', 'Hitmontop', 95, 35, 95, 110, 50, 70, NULL, NULL, 'Fighting', NULL, 138, ''),
(238, 'Smoochum', 'Smoochum', 30, 85, 15, 65, 45, 65, NULL, NULL, 'Ice', 'Psychic', 87, ''),
(239, 'Elekid', 'Elekid', 63, 65, 37, 55, 45, 95, NULL, NULL, 'Electric', NULL, 106, ''),
(240, 'Magby', 'Magby', 75, 70, 37, 55, 45, 83, NULL, NULL, 'Fire', NULL, 117, ''),
(241, 'Miltank', 'Miltank', 80, 40, 105, 70, 95, 100, NULL, NULL, 'Normal', NULL, 200, ''),
(242, 'Blissey', 'Blissey', 120, 120, 150, 135, 255, 55, NULL, NULL, 'Normal', NULL, 255, ''),
(243, 'Raikou', 'Raikou', 85, 115, 75, 100, 90, 115, NULL, NULL, 'Electric', NULL, 216, ''),
(244, 'Entei', 'Entei', 115, 90, 85, 75, 115, 100, NULL, NULL, 'Fire', NULL, 217, ''),
(245, 'Suicune', 'Suicune', 75, 90, 115, 115, 100, 85, NULL, NULL, 'Water', NULL, 215, ''),
(246, 'Larvitar', 'Larvitar', 64, 45, 50, 50, 50, 41, 'Pupitar', 30, 'Rock', 'Ground', 67, ''),
(247, 'Pupitar', 'Pupitar', 84, 65, 70, 70, 70, 51, 'Tyranitar', 55, 'Rock', 'Ground', 144, ''),
(248, 'Tyranitar', 'Tyranitar', 134, 95, 110, 100, 100, 61, NULL, NULL, 'Rock', 'Dark', 218, ''),
(249, 'Lugia', 'Lugia', 90, 90, 130, 154, 106, 110, NULL, NULL, 'Psychic', 'Flying', 220, ''),
(250, 'Ho-oh', 'Ho-oh', 130, 110, 90, 154, 106, 90, NULL, NULL, 'Fire', 'Flying', 220, ''),
(251, 'Celebi', 'Celebi', 100, 100, 100, 100, 100, 100, NULL, NULL, 'Psychic', 'Grass', 64, ''),
(252, 'Treecko', 'Treecko', 45, 65, 35, 55, 40, 70, NULL, NULL, 'Grass', NULL, 65, ''),
(253, 'Grovyle', 'Grovyle', 65, 85, 45, 65, 50, 95, NULL, NULL, 'Grass', NULL, 141, ''),
(254, 'Sceptile', 'Sceptile', 85, 105, 65, 85, 70, 120, NULL, NULL, 'Grass', NULL, 208, ''),
(255, 'Torchic', 'Torchic', 60, 70, 40, 50, 45, 45, NULL, NULL, 'Fire', NULL, 65, ''),
(256, 'Combusken', 'Combusken', 85, 85, 60, 60, 60, 55, NULL, NULL, 'Fire', 'Fighting', 142, ''),
(257, 'Blaziken', 'Blaziken', 120, 110, 70, 70, 80, 80, NULL, NULL, 'Fire', 'Fighting', 209, ''),
(258, 'Mudkip', 'Mudkip', 70, 50, 50, 50, 50, 40, NULL, NULL, 'Water', NULL, 65, ''),
(259, 'Marshtomp', 'Marshtomp', 85, 60, 70, 70, 70, 50, NULL, NULL, 'Water', 'Ground', 143, ''),
(260, 'Swampert', 'Swampert', 110, 85, 90, 90, 100, 60, NULL, NULL, 'Water', 'Ground', 210, ''),
(261, 'Poochyena', 'Poochyena', 55, 30, 35, 30, 35, 35, NULL, NULL, 'Dark', NULL, 55, ''),
(262, 'Mightyena', 'Mightyena', 90, 60, 70, 60, 70, 70, NULL, NULL, 'Dark', NULL, 128, ''),
(263, 'Zigzagoon', 'Zigzagoon', 30, 30, 41, 41, 38, 60, NULL, NULL, 'Normal', NULL, 60, ''),
(264, 'Linoone', 'Linoone', 70, 50, 61, 61, 78, 100, NULL, NULL, 'Normal', NULL, 128, ''),
(265, 'Wurmple', 'Wurmple', 45, 20, 35, 30, 45, 20, NULL, NULL, 'Bug', NULL, 54, ''),
(266, 'Silcoon', 'Silcoon', 35, 25, 55, 25, 50, 15, NULL, NULL, 'Bug', NULL, 72, ''),
(267, 'Beautifly', 'Beautifly', 70, 90, 50, 50, 60, 65, NULL, NULL, 'Bug', 'Flying', 161, ''),
(268, 'Cascoon', 'Cascoon', 35, 25, 55, 25, 50, 15, NULL, NULL, 'Bug', NULL, 72, ''),
(269, 'Dustox', 'Dustox', 50, 50, 70, 90, 60, 65, NULL, NULL, 'Bug', 'Poison', 161, ''),
(270, 'Lotad', 'Lotad', 30, 40, 30, 50, 40, 30, NULL, NULL, 'Water', 'Grass', 74, ''),
(271, 'Lombre', 'Lombre', 50, 60, 50, 70, 60, 50, NULL, NULL, 'Water', 'Grass', 141, ''),
(272, 'Ludicolo', 'Ludicolo', 70, 90, 70, 100, 80, 70, NULL, NULL, 'Water', 'Grass', 181, ''),
(273, 'Seedot', 'Seedot', 40, 30, 50, 30, 40, 30, NULL, NULL, 'Grass', NULL, 74, ''),
(274, 'Nuzleaf', 'Nuzleaf', 70, 60, 40, 40, 70, 60, NULL, NULL, 'Grass', 'Dark', 141, ''),
(275, 'Shiftry', 'Shiftry', 100, 90, 60, 60, 90, 80, NULL, NULL, 'Grass', 'Dark', 181, ''),
(276, 'Taillow', 'Taillow', 55, 30, 30, 30, 40, 85, NULL, NULL, 'Normal', 'Flying', 59, ''),
(277, 'Swellow', 'Swellow', 85, 50, 60, 50, 60, 125, NULL, NULL, 'Normal', 'Flying', 162, ''),
(278, 'Wingull', 'Wingull', 30, 55, 30, 30, 40, 85, NULL, NULL, 'Water', 'Flying', 64, ''),
(279, 'Pelipper', 'Pelipper', 50, 85, 100, 70, 60, 65, NULL, NULL, 'Water', 'Flying', 164, ''),
(280, 'Ralts', 'Ralts', 25, 45, 25, 35, 28, 40, NULL, NULL, 'Psychic', NULL, 70, ''),
(281, 'Kirlia', 'Kirlia', 35, 65, 35, 55, 38, 50, NULL, NULL, 'Psychic', NULL, 140, ''),
(282, 'Gardevoir', 'Gardevoir', 65, 125, 65, 115, 68, 80, NULL, NULL, 'Psychic', NULL, 208, ''),
(283, 'Surskit', 'Surskit', 30, 50, 32, 52, 40, 65, NULL, NULL, 'Bug', 'Water', 63, ''),
(284, 'Masquerain', 'Masquerain', 60, 80, 62, 82, 70, 60, NULL, NULL, 'Bug', 'Flying', 128, ''),
(285, 'Shroomish', 'Shroomish', 40, 40, 60, 60, 60, 35, NULL, NULL, 'Grass', NULL, 65, ''),
(286, 'Breloom', 'Breloom', 130, 60, 80, 60, 60, 70, NULL, NULL, 'Grass', 'Fighting', 165, ''),
(287, 'Slakoth', 'Slakoth', 60, 35, 60, 35, 60, 30, NULL, NULL, 'Normal', NULL, 83, ''),
(288, 'Vigoroth', 'Vigoroth', 80, 55, 80, 55, 80, 90, NULL, NULL, 'Normal', NULL, 126, ''),
(289, 'Slaking', 'Slaking', 160, 95, 100, 65, 150, 100, NULL, NULL, 'Normal', NULL, 210, ''),
(290, 'Nincada', 'Nincada', 45, 30, 90, 30, 31, 40, NULL, NULL, 'Bug', 'Ground', 65, ''),
(291, 'Ninjask', 'Ninjask', 90, 50, 45, 50, 61, 160, NULL, NULL, 'Bug', 'Flying', 155, ''),
(292, 'Shedinja', 'Shedinja', 90, 30, 45, 30, 1, 40, NULL, NULL, 'Bug', 'Ghost', 95, ''),
(293, 'Whismur', 'Whismur', 51, 51, 23, 23, 64, 28, NULL, NULL, 'Normal', NULL, 68, ''),
(294, 'Loudred', 'Loudred', 71, 71, 43, 43, 84, 48, NULL, NULL, 'Normal', NULL, 126, ''),
(295, 'Exploud', 'Exploud', 91, 91, 63, 63, 104, 68, NULL, NULL, 'Normal', NULL, 184, ''),
(296, 'Makuhita', 'Makuhita', 60, 20, 30, 30, 72, 25, NULL, NULL, 'Fighting', NULL, 87, ''),
(297, 'Hariyama', 'Hariyama', 120, 40, 60, 60, 144, 50, NULL, NULL, 'Fighting', NULL, 184, ''),
(298, 'Azurill', 'Azurill', 20, 20, 40, 40, 50, 20, NULL, NULL, 'Normal', NULL, 33, ''),
(299, 'Nosepass', 'Nosepass', 45, 45, 135, 90, 30, 30, NULL, NULL, 'Rock', NULL, 108, ''),
(300, 'Skitty', 'Skitty', 45, 35, 45, 35, 50, 50, NULL, NULL, 'Normal', NULL, 65, ''),
(301, 'Delcatty', 'Delcatty', 65, 55, 65, 55, 70, 70, NULL, NULL, 'Normal', NULL, 138, ''),
(302, 'Sableye', 'Sableye', 75, 65, 75, 65, 50, 50, NULL, NULL, 'Dark', 'Ghost', 98, ''),
(303, 'Mawile', 'Mawile', 85, 55, 85, 55, 50, 50, NULL, NULL, 'Steel', NULL, 98, ''),
(304, 'Aron', 'Aron', 70, 40, 100, 40, 50, 30, NULL, NULL, 'Steel', 'Rock', 96, ''),
(305, 'Lairon', 'Lairon', 90, 50, 140, 50, 60, 40, NULL, NULL, 'Steel', 'Rock', 152, ''),
(306, 'Aggron', 'Aggron', 110, 60, 180, 60, 70, 50, NULL, NULL, 'Steel', 'Rock', 205, ''),
(307, 'Meditite', 'Meditite', 40, 40, 55, 55, 30, 60, NULL, NULL, 'Fighting', 'Psychic', 91, ''),
(308, 'Medicham', 'Medicham', 60, 60, 75, 75, 60, 80, NULL, NULL, 'Fighting', 'Psychic', 153, ''),
(309, 'Electrike', 'Electrike', 45, 65, 40, 40, 40, 65, NULL, NULL, 'Electric', NULL, 104, ''),
(310, 'Manectric', 'Manectric', 75, 105, 60, 60, 70, 105, NULL, NULL, 'Electric', NULL, 168, ''),
(311, 'Plusle', 'Plusle', 50, 85, 40, 75, 60, 95, NULL, NULL, 'Electric', NULL, 120, ''),
(312, 'Minun', 'Minun', 40, 75, 50, 85, 60, 95, NULL, NULL, 'Electric', NULL, 120, ''),
(313, 'Volbeat', 'Volbeat', 73, 47, 55, 75, 65, 85, NULL, NULL, 'Bug', NULL, 146, ''),
(314, 'Illumise', 'Illumise', 47, 73, 55, 75, 65, 85, NULL, NULL, 'Bug', NULL, 146, ''),
(315, 'Roselia', 'Roselia', 60, 100, 45, 80, 50, 65, NULL, NULL, 'Grass', 'Poison', 152, ''),
(316, 'Gulpin', 'Gulpin', 43, 43, 53, 53, 70, 40, NULL, NULL, 'Poison', NULL, 75, ''),
(317, 'Swalot', 'Swalot', 73, 73, 83, 83, 100, 55, NULL, NULL, 'Poison', NULL, 168, ''),
(318, 'Carvanha', 'Carvanha', 90, 65, 20, 20, 45, 65, NULL, NULL, 'Water', 'Dark', 88, ''),
(319, 'Sharpedo', 'Sharpedo', 120, 95, 40, 40, 70, 95, NULL, NULL, 'Water', 'Dark', 175, ''),
(320, 'Wailmer', 'Wailmer', 70, 70, 35, 35, 130, 60, NULL, NULL, 'Water', NULL, 137, ''),
(321, 'Wailord', 'Wailord', 90, 90, 45, 45, 170, 60, NULL, NULL, 'Water', NULL, 206, ''),
(322, 'Numel', 'Numel', 60, 65, 40, 45, 60, 35, NULL, NULL, 'Fire', 'Ground', 88, ''),
(323, 'Camerupt', 'Camerupt', 100, 105, 70, 75, 70, 40, NULL, NULL, 'Fire', 'Ground', 175, ''),
(324, 'Torkoal', 'Torkoal', 85, 85, 140, 70, 70, 20, NULL, NULL, 'Fire', NULL, 161, ''),
(325, 'Spoink', 'Spoink', 25, 70, 35, 80, 60, 60, NULL, NULL, 'Psychic', NULL, 89, ''),
(326, 'Grumpig', 'Grumpig', 45, 90, 65, 110, 80, 80, NULL, NULL, 'Psychic', NULL, 164, ''),
(327, 'Spinda', 'Spinda', 60, 60, 60, 60, 60, 60, NULL, NULL, 'Normal', NULL, 85, ''),
(328, 'Trapinch', 'Trapinch', 100, 45, 45, 45, 45, 10, NULL, NULL, 'Ground', NULL, 73, ''),
(329, 'Vibrava', 'Vibrava', 70, 50, 50, 50, 50, 70, NULL, NULL, 'Ground', 'Dragon', 126, ''),
(330, 'Flygon', 'Flygon', 100, 80, 80, 80, 80, 100, NULL, NULL, 'Ground', 'Dragon', 197, ''),
(331, 'Cacnea', 'Cacnea', 85, 85, 40, 40, 50, 35, NULL, NULL, 'Grass', NULL, 97, ''),
(332, 'Cacturne', 'Cacturne', 115, 115, 60, 60, 70, 55, NULL, NULL, 'Grass', 'Dark', 177, ''),
(333, 'Swablu', 'Swablu', 40, 40, 60, 75, 45, 50, NULL, NULL, 'Normal', 'Flying', 74, ''),
(334, 'Altaria', 'Altaria', 70, 70, 90, 105, 75, 80, NULL, NULL, 'Dragon', 'Flying', 188, ''),
(335, 'Zangoose', 'Zangoose', 115, 60, 60, 60, 73, 90, NULL, NULL, 'Normal', NULL, 165, ''),
(336, 'Seviper', 'Seviper', 100, 100, 60, 60, 73, 65, NULL, NULL, 'Poison', NULL, 165, ''),
(337, 'Lunatone', 'Lunatone', 55, 95, 65, 85, 70, 70, NULL, NULL, 'Rock', 'Psychic', 150, ''),
(338, 'SolRock', 'SolRock', 95, 55, 85, 65, 70, 70, NULL, NULL, 'Rock', 'Psychic', 150, ''),
(339, 'Barboach', 'Barboach', 48, 46, 43, 41, 50, 60, NULL, NULL, 'Water', 'Ground', 92, ''),
(340, 'Whiscash', 'Whiscash', 78, 76, 73, 71, 110, 60, NULL, NULL, 'Water', 'Ground', 158, ''),
(341, 'Corphish', 'Corphish', 80, 50, 65, 35, 43, 35, NULL, NULL, 'Water', NULL, 111, ''),
(342, 'Crawdaunt', 'Crawdaunt', 120, 90, 85, 55, 63, 55, NULL, NULL, 'Water', 'Dark', 161, ''),
(343, 'Baltoy', 'Baltoy', 40, 40, 55, 70, 40, 55, NULL, NULL, 'Ground', 'Psychic', 58, ''),
(344, 'Claydol', 'Claydol', 70, 70, 105, 120, 60, 75, NULL, NULL, 'Ground', 'Psychic', 189, ''),
(345, 'Lileep', 'Lileep', 41, 61, 77, 87, 66, 23, NULL, NULL, 'Rock', 'Grass', 99, ''),
(346, 'Cradily', 'Cradily', 81, 81, 97, 107, 86, 43, NULL, NULL, 'Rock', 'Grass', 199, ''),
(347, 'Anorith', 'Anorith', 95, 40, 50, 50, 45, 75, NULL, NULL, 'Rock', 'Bug', 99, ''),
(348, 'Armaldo', 'Armaldo', 125, 70, 100, 80, 75, 45, NULL, NULL, 'Rock', 'Bug', 199, ''),
(349, 'Feebas', 'Feebas', 15, 10, 20, 55, 20, 80, NULL, NULL, 'Water', NULL, 61, ''),
(350, 'Milotic', 'Milotic', 60, 100, 79, 125, 95, 81, NULL, NULL, 'Water', NULL, 213, ''),
(351, 'Castform', 'Castform', 70, 70, 70, 70, 70, 70, NULL, NULL, 'Normal', NULL, 145, ''),
(352, 'Kecleon', 'Kecleon', 90, 60, 70, 120, 60, 40, NULL, NULL, 'Normal', NULL, 132, ''),
(353, 'Shuppet', 'Shuppet', 75, 63, 35, 33, 44, 45, NULL, NULL, 'Ghost', NULL, 97, ''),
(354, 'Banette', 'Banette', 115, 83, 65, 63, 64, 65, NULL, NULL, 'Ghost', NULL, 179, ''),
(355, 'Duskull', 'Duskull', 40, 30, 90, 90, 20, 25, NULL, NULL, 'Ghost', NULL, 97, ''),
(356, 'Dusclops', 'Dusclops', 70, 60, 130, 130, 40, 25, NULL, NULL, 'Ghost', NULL, 179, ''),
(357, 'Tropius', 'Tropius', 68, 72, 83, 87, 99, 51, NULL, NULL, 'Grass', 'Flying', 169, ''),
(358, 'Chimecho', 'Chimecho', 50, 95, 70, 80, 65, 65, NULL, NULL, 'Psychic', NULL, 147, ''),
(359, 'Absol', 'Absol', 130, 75, 60, 60, 65, 75, NULL, NULL, 'Dark', NULL, 174, ''),
(360, 'Wynaut', 'Wynaut', 23, 23, 48, 48, 95, 23, NULL, NULL, 'Psychic', NULL, 44, ''),
(361, 'Snorunt', 'Snorunt', 50, 50, 50, 50, 50, 50, NULL, NULL, 'Ice', NULL, 74, ''),
(362, 'Glalie', 'Glalie', 80, 80, 80, 80, 80, 80, NULL, NULL, 'Ice', NULL, 187, ''),
(363, 'Spheal', 'Spheal', 40, 55, 50, 50, 70, 25, NULL, NULL, 'Ice', 'Water', 75, ''),
(364, 'Sealeo', 'Sealeo', 60, 75, 70, 70, 90, 45, NULL, NULL, 'Ice', 'Water', 128, ''),
(365, 'Walrein', 'Walrein', 80, 95, 90, 90, 110, 65, NULL, NULL, 'Ice', 'Water', 192, ''),
(366, 'Clamperl', 'Clamperl', 64, 74, 85, 55, 35, 32, NULL, NULL, 'Water', NULL, 142, ''),
(367, 'Huntail', 'Huntail', 104, 94, 105, 75, 55, 52, NULL, NULL, 'Water', NULL, 178, ''),
(368, 'Gorebyss', 'Gorebyss', 84, 114, 105, 75, 55, 52, NULL, NULL, 'Water', NULL, 178, ''),
(369, 'Relicanth', 'Relicanth', 90, 45, 130, 65, 100, 55, NULL, NULL, 'Water', 'Rock', 198, ''),
(370, 'Luvdisc', 'Luvdisc', 30, 40, 55, 65, 43, 97, NULL, NULL, 'Water', NULL, 110, ''),
(371, 'Bagon', 'Bagon', 75, 40, 60, 30, 45, 50, NULL, NULL, 'Dragon', NULL, 89, ''),
(372, 'Shelgon', 'Shelgon', 95, 60, 100, 50, 65, 50, NULL, NULL, 'Dragon', NULL, 144, ''),
(373, 'Salamence', 'Salamence', 135, 110, 80, 80, 95, 100, NULL, NULL, 'Dragon', 'Flying', 218, ''),
(374, 'Beldum', 'Beldum', 55, 35, 80, 60, 40, 30, NULL, NULL, 'Steel', 'Psychic', 103, ''),
(375, 'Metang', 'Metang', 75, 55, 100, 80, 60, 50, NULL, NULL, 'Steel', 'Psychic', 153, ''),
(376, 'Metagross', 'Metagross', 135, 95, 130, 90, 80, 70, NULL, NULL, 'Steel', 'Psychic', 210, ''),
(377, 'RegiRock', 'RegiRock', 100, 50, 200, 100, 80, 50, NULL, NULL, 'Rock', NULL, 217, ''),
(378, 'RegIce', 'RegIce', 50, 100, 100, 200, 80, 50, NULL, NULL, 'Ice', NULL, 216, ''),
(379, 'RegiSteel', 'RegiSteel', 75, 75, 150, 150, 80, 50, NULL, NULL, 'Steel', NULL, 215, ''),
(380, 'Latias', 'Latias', 80, 110, 90, 130, 80, 110, NULL, NULL, 'Dragon', 'Psychic', 211, ''),
(381, 'Latios', 'Latios', 90, 130, 80, 110, 80, 110, NULL, NULL, 'Dragon', 'Psychic', 211, ''),
(382, 'Kyogre', 'Kyogre', 100, 150, 90, 140, 100, 90, NULL, NULL, 'Water', NULL, 218, ''),
(383, 'Groudon', 'Groudon', 150, 100, 140, 90, 100, 90, NULL, NULL, 'Ground', NULL, 218, ''),
(384, 'Rayquaza', 'Rayquaza', 150, 150, 90, 90, 105, 95, NULL, NULL, 'Dragon', 'Flying', 220, ''),
(385, 'Jirachi', 'Jirachi', 100, 100, 100, 100, 100, 100, NULL, NULL, 'Steel', 'Psychic', 215, ''),
(386, 'Deoxys', 'Deoxys', 150, 150, 50, 50, 50, 150, NULL, NULL, 'Psychic', NULL, 215, ''),
(387, 'Turtwig', 'Turtwig', 68, 45, 64, 55, 55, 31, NULL, NULL, 'Grass', NULL, 64, ''),
(388, 'Grotle', 'Grotle', 89, 55, 85, 65, 75, 36, NULL, NULL, 'Grass', NULL, 141, ''),
(389, 'Torterra', 'Torterra', 109, 75, 105, 85, 95, 56, NULL, NULL, 'Grass', 'Ground', 208, ''),
(390, 'Chimchar', 'Chimchar', 58, 58, 44, 44, 44, 61, NULL, NULL, 'Fire', NULL, 65, ''),
(391, 'Monferno', 'Monferno', 78, 78, 52, 52, 64, 81, NULL, NULL, 'Fire', 'Fighting', 142, ''),
(392, 'Infernape', 'Infernape', 104, 104, 71, 71, 76, 108, NULL, NULL, 'Fire', 'Fighting', 209, ''),
(393, 'Piplup', 'Piplup', 51, 61, 53, 56, 53, 40, NULL, NULL, 'Water', NULL, 66, ''),
(394, 'Prinplup', 'Prinplup', 66, 81, 68, 76, 64, 50, NULL, NULL, 'Water', NULL, 143, ''),
(395, 'Empoleon', 'Empoleon', 86, 111, 88, 101, 84, 60, NULL, NULL, 'Water', 'Steel', 210, ''),
(396, 'Starly', 'Starly', 55, 30, 30, 30, 40, 60, NULL, NULL, 'Normal', 'Flying', 56, ''),
(397, 'Staravia', 'Staravia', 75, 40, 50, 40, 55, 80, NULL, NULL, 'Normal', 'Flying', 113, ''),
(398, 'Staraptor', 'Staraptor', 120, 50, 70, 50, 85, 100, NULL, NULL, 'Normal', 'Flying', 172, ''),
(399, 'Bidoof', 'Bidoof', 45, 35, 40, 40, 59, 31, NULL, NULL, 'Normal', NULL, 58, ''),
(400, 'Bibarel', 'Bibarel', 85, 55, 60, 60, 79, 71, NULL, NULL, 'Normal', 'Water', 116, ''),
(401, 'Kricketot', 'Kricketot', 25, 25, 41, 41, 37, 25, NULL, NULL, 'Bug', NULL, 54, ''),
(402, 'Kricketune', 'Kricketune', 85, 55, 51, 51, 77, 65, NULL, NULL, 'Bug', NULL, 159, ''),
(403, 'Shinx', 'Shinx', 65, 40, 34, 34, 45, 45, NULL, NULL, 'Electric', NULL, 60, ''),
(404, 'Luxio', 'Luxio', 85, 60, 49, 49, 60, 60, NULL, NULL, 'Electric', NULL, 117, ''),
(405, 'Luxray', 'Luxray', 120, 95, 79, 79, 80, 70, NULL, NULL, 'Electric', NULL, 194, ''),
(406, 'Budew', 'Budew', 30, 50, 35, 70, 40, 55, NULL, NULL, 'Grass', 'Poison', 68, ''),
(407, 'Roserade', 'Roserade', 70, 125, 55, 105, 60, 90, NULL, NULL, 'Grass', 'Poison', 204, ''),
(408, 'Cranidos', 'Cranidos', 125, 30, 40, 30, 67, 58, NULL, NULL, 'Rock', NULL, 99, ''),
(409, 'Rampardos', 'Rampardos', 165, 65, 60, 50, 97, 58, NULL, NULL, 'Rock', NULL, 199, ''),
(410, 'Shieldon', 'Shieldon', 42, 42, 118, 88, 30, 30, NULL, NULL, 'Rock', 'Steel', 99, ''),
(411, 'Bastiodon', 'Bastiodon', 52, 47, 168, 138, 60, 30, NULL, NULL, 'Rock', 'Steel', 199, ''),
(412, 'Burmy', 'Burmy', 29, 29, 45, 45, 40, 36, NULL, NULL, 'Bug', NULL, 61, ''),
(413, 'Wormadam', 'Wormadam', 59, 79, 85, 105, 60, 36, NULL, NULL, 'Bug', 'Grass', 159, ''),
(414, 'Mothim', 'Mothim', 94, 94, 50, 50, 70, 66, NULL, NULL, 'Bug', 'Flying', 159, ''),
(415, 'Combee', 'Combee', 30, 30, 42, 42, 30, 70, NULL, NULL, 'Bug', 'Flying', 63, ''),
(416, 'Vespiquen', 'Vespiquen', 80, 80, 102, 102, 70, 40, NULL, NULL, 'Bug', 'Flying', 188, ''),
(417, 'Pachirisu', 'Pachirisu', 45, 45, 70, 90, 60, 95, NULL, NULL, 'Electric', NULL, 120, ''),
(418, 'Buizel', 'Buizel', 65, 60, 35, 30, 55, 85, NULL, NULL, 'Water', NULL, 75, ''),
(419, 'Floatzel', 'Floatzel', 105, 85, 55, 50, 85, 115, NULL, NULL, 'Water', NULL, 178, ''),
(420, 'Cherubi', 'Cherubi', 35, 62, 45, 53, 45, 35, NULL, NULL, 'Grass', NULL, 68, ''),
(421, 'Cherrim', 'Cherrim', 60, 87, 70, 78, 70, 85, NULL, NULL, 'Grass', NULL, 133, ''),
(422, 'Shellos', 'Shellos', 48, 57, 48, 62, 76, 34, NULL, NULL, 'Water', NULL, 73, ''),
(423, 'Gastrodon', 'Gastrodon', 83, 92, 68, 82, 111, 39, NULL, NULL, 'Water', 'Ground', 176, ''),
(424, 'Ambipom', 'Ambipom', 100, 60, 66, 66, 75, 115, NULL, NULL, 'Normal', NULL, 186, ''),
(425, 'Drifloon', 'Drifloon', 50, 60, 34, 44, 90, 70, NULL, NULL, 'Ghost', 'Flying', 127, ''),
(426, 'Drifblim', 'Drifblim', 80, 90, 44, 54, 150, 80, NULL, NULL, 'Ghost', 'Flying', 204, ''),
(427, 'Buneary', 'Buneary', 66, 44, 44, 56, 55, 85, NULL, NULL, 'Normal', NULL, 84, ''),
(428, 'Lopunny', 'Lopunny', 76, 54, 84, 96, 65, 105, NULL, NULL, 'Normal', NULL, 178, ''),
(429, 'Mismagius', 'Mismagius', 60, 105, 60, 105, 60, 105, NULL, NULL, 'Ghost', NULL, 187, ''),
(430, 'Honchkrow', 'Honchkrow', 125, 105, 52, 52, 100, 71, NULL, NULL, 'Dark', 'Flying', 187, ''),
(431, 'Glameow', 'Glameow', 55, 42, 42, 37, 49, 85, NULL, NULL, 'Normal', NULL, 71, ''),
(432, 'Purugly', 'Purugly', 82, 64, 64, 59, 71, 112, NULL, NULL, 'Normal', NULL, 183, ''),
(433, 'Chingling', 'Chingling', 30, 65, 50, 50, 45, 45, NULL, NULL, 'Psychic', NULL, 74, ''),
(434, 'Stunky', 'Stunky', 63, 41, 47, 41, 63, 74, NULL, NULL, 'Poison', 'Dark', 79, ''),
(435, 'Skuntank', 'Skuntank', 93, 71, 67, 61, 103, 84, NULL, NULL, 'Poison', 'Dark', 209, ''),
(436, 'Bronzor', 'Bronzor', 24, 24, 86, 86, 57, 23, NULL, NULL, 'Steel', 'Psychic', 72, ''),
(437, 'Bronzong', 'Bronzong', 89, 79, 116, 116, 67, 33, NULL, NULL, 'Steel', 'Psychic', 188, ''),
(438, 'Bonsly', 'Bonsly', 80, 10, 95, 45, 50, 10, NULL, NULL, 'Rock', NULL, 68, ''),
(439, 'Mime Jr.', 'Mime Jr.', 25, 70, 45, 90, 20, 60, NULL, NULL, 'Psychic', NULL, 78, ''),
(440, 'Happiny', 'Happiny', 5, 15, 5, 65, 100, 30, NULL, NULL, 'Normal', NULL, 255, ''),
(441, 'Chatot', 'Chatot', 65, 92, 45, 42, 76, 91, NULL, NULL, 'Normal', 'Flying', 107, ''),
(442, 'Spiritomb', 'Spiritomb', 92, 92, 108, 108, 50, 35, NULL, NULL, 'Ghost', 'Dark', 168, ''),
(443, 'Gible', 'Gible', 70, 40, 45, 45, 58, 42, NULL, NULL, 'Dragon', 'Ground', 67, ''),
(444, 'Gabite', 'Gabite', 90, 50, 65, 55, 68, 82, NULL, NULL, 'Dragon', 'Ground', 144, ''),
(445, 'Garchomp', 'Garchomp', 130, 80, 95, 85, 108, 102, NULL, NULL, 'Dragon', 'Ground', 218, ''),
(446, 'Munchlax', 'Munchlax', 85, 40, 40, 85, 135, 5, NULL, NULL, 'Normal', NULL, 94, ''),
(447, 'Riolu', 'Riolu', 70, 35, 40, 40, 40, 60, NULL, NULL, 'Fighting', NULL, 72, ''),
(448, 'Lucario', 'Lucario', 110, 115, 70, 70, 70, 90, NULL, NULL, 'Fighting', 'Steel', 204, ''),
(449, 'Hippopotas', 'Hippopotas', 72, 38, 78, 42, 68, 32, NULL, NULL, 'Ground', NULL, 95, ''),
(450, 'Hippowdon', 'Hippowdon', 112, 68, 118, 72, 108, 47, NULL, NULL, 'Ground', NULL, 198, ''),
(451, 'Skorupi', 'Skorupi', 50, 30, 90, 55, 40, 65, NULL, NULL, 'Poison', 'Bug', 114, ''),
(452, 'Drapion', 'Drapion', 90, 60, 110, 75, 70, 95, NULL, NULL, 'Poison', 'Dark', 204, ''),
(453, 'Croagunk', 'Croagunk', 61, 61, 40, 40, 48, 50, NULL, NULL, 'Poison', 'Fighting', 83, ''),
(454, 'Toxicroak', 'Toxicroak', 106, 86, 65, 65, 83, 85, NULL, NULL, 'Poison', 'Fighting', 181, ''),
(455, 'Carnivine', 'Carnivine', 100, 90, 72, 72, 74, 46, NULL, NULL, 'Grass', NULL, 164, ''),
(456, 'Finneon', 'Finneon', 49, 49, 56, 61, 49, 66, NULL, NULL, 'Water', NULL, 90, ''),
(457, 'Lumineon', 'Lumineon', 69, 69, 76, 86, 69, 91, NULL, NULL, 'Water', NULL, 156, ''),
(458, 'Mantyke', 'Mantyke', 20, 60, 50, 120, 45, 50, NULL, NULL, 'Water', 'Flying', 108, ''),
(459, 'Snover', 'Snover', 62, 62, 50, 60, 60, 40, NULL, NULL, 'Grass', 'Ice', 131, ''),
(460, 'Abomasnow', 'Abomasnow', 92, 92, 75, 85, 90, 60, NULL, NULL, 'Grass', 'Ice', 214, ''),
(461, 'Weavile', 'Weavile', 120, 45, 65, 85, 70, 125, NULL, NULL, 'Dark', 'Ice', 199, ''),
(462, 'Magnezone', 'Magnezone', 70, 130, 115, 90, 70, 60, NULL, NULL, 'Electric', 'Steel', 211, ''),
(463, 'Lickilicky', 'Lickilicky', 85, 80, 95, 95, 110, 50, NULL, NULL, 'Normal', NULL, 193, ''),
(464, 'Rhyperior', 'Rhyperior', 140, 55, 130, 55, 115, 40, NULL, NULL, 'Ground', 'Rock', 217, ''),
(465, 'Tangrowth', 'Tangrowth', 100, 110, 125, 50, 100, 50, NULL, NULL, 'Grass', NULL, 211, ''),
(466, 'Electivire', 'Electivire', 123, 95, 67, 85, 75, 95, NULL, NULL, 'Electric', NULL, 199, ''),
(467, 'Magmortar', 'Magmortar', 95, 125, 67, 95, 75, 83, NULL, NULL, 'Fire', NULL, 199, ''),
(468, 'Togekiss', 'Togekiss', 50, 120, 95, 115, 85, 80, NULL, NULL, 'Normal', 'Flying', 220, ''),
(469, 'Yanmega', 'Yanmega', 76, 116, 86, 56, 86, 95, NULL, NULL, 'Bug', 'Flying', 198, ''),
(470, 'Leafeon', 'Leafeon', 110, 60, 130, 65, 65, 95, NULL, NULL, 'Grass', NULL, 196, ''),
(471, 'Glaceon', 'Glaceon', 60, 130, 110, 95, 65, 65, NULL, NULL, 'Ice', NULL, 196, ''),
(472, 'Gliscor', 'Gliscor', 95, 45, 125, 75, 75, 95, NULL, NULL, 'Ground', 'Flying', 192, ''),
(473, 'Mamoswine', 'Mamoswine', 130, 70, 80, 60, 110, 80, NULL, NULL, 'Ice', 'Ground', 207, ''),
(474, 'Porygon-Z', 'Porygon-Z', 80, 135, 70, 75, 85, 90, NULL, NULL, 'Normal', NULL, 185, ''),
(475, 'Gallade', 'Gallade', 125, 65, 65, 115, 68, 80, NULL, NULL, 'Psychic', 'Fighting', 208, ''),
(476, 'Probopass', 'Probopass', 55, 75, 145, 150, 60, 40, NULL, NULL, 'Rock', 'Steel', 198, ''),
(477, 'Dusknoir', 'Dusknoir', 100, 65, 135, 135, 45, 45, NULL, NULL, 'Ghost', NULL, 210, ''),
(478, 'Froslass', 'Froslass', 80, 80, 70, 70, 70, 110, NULL, NULL, 'Ice', 'Ghost', 187, ''),
(479, 'Rotom', 'Rotom', 50, 95, 77, 77, 50, 91, NULL, NULL, 'Electric', 'Ghost', 132, ''),
(480, 'Uxie', 'Uxie', 75, 75, 130, 130, 75, 95, NULL, NULL, 'Psychic', NULL, 210, ''),
(481, 'Mesprit', 'Mesprit', 105, 105, 105, 105, 80, 80, NULL, NULL, 'Psychic', NULL, 210, ''),
(482, 'Azelf', 'Azelf', 125, 125, 70, 70, 75, 115, NULL, NULL, 'Psychic', NULL, 210, ''),
(483, 'Dialga', 'Dialga', 120, 150, 120, 100, 100, 90, NULL, NULL, 'Steel', 'Dragon', 220, ''),
(484, 'Palkia', 'Palkia', 120, 150, 100, 120, 90, 100, NULL, NULL, 'Water', 'Dragon', 220, ''),
(485, 'Heatran', 'Heatran', 90, 130, 106, 106, 91, 77, NULL, NULL, 'Fire', 'Steel', 215, ''),
(486, 'Regigigas', 'Regigigas', 160, 80, 110, 110, 110, 100, NULL, NULL, 'Normal', NULL, 220, ''),
(487, 'Giratina', 'Giratina', 100, 100, 120, 120, 150, 90, NULL, NULL, 'Ghost', 'Dragon', 220, ''),
(488, 'Cresselia', 'Cresselia', 70, 75, 120, 130, 120, 85, NULL, NULL, 'Psychic', NULL, 210, ''),
(489, 'Phione', 'Phione', 80, 80, 80, 80, 80, 80, NULL, NULL, 'Water', NULL, 165, ''),
(490, 'Manaphy', 'Manaphy', 100, 100, 100, 100, 100, 100, NULL, NULL, 'Water', NULL, 215, ''),
(491, 'Darkrai', 'Darkrai', 90, 135, 90, 90, 70, 125, NULL, NULL, 'Dark', NULL, 210, ''),
(492, 'Shaymin', 'Shaymin', 100, 100, 100, 100, 100, 100, NULL, NULL, 'Grass', NULL, 64, ''),
(493, 'Arceus', 'Arceus', 120, 120, 120, 120, 120, 120, NULL, NULL, 'Normal', NULL, 255, ''),
(494, 'Victini', 'Victini', 100, 100, 100, 100, 100, 100, 'none', NULL, 'Fire', 'Psychic', 270, 'This PokÃ©mon brings victory. It is said that Trainers with Victini always win, regardless of the type of encounter.'),
(495, 'Snivy', 'Snivy', 45, 45, 55, 55, 45, 64, 'none', NULL, 'Grass', NULL, 28, 'They photosynthesize by bathing their tails in sunlight. When they are not feeling well, their tails droop.'),
(496, 'Servine', 'Servine', 60, 60, 75, 75, 60, 83, 'none', NULL, 'Grass', NULL, 145, 'It moves along the ground as if sliding. Its swift movements befuddle its foes, and it then attacks with a vine whip.'),
(497, 'Serperior', 'Serperior', 75, 75, 95, 95, 75, 113, 'none', NULL, 'Grass', NULL, 238, 'It can stop its opponentsâ€™ movements with just a glare. It takes in solar energy and boosts it internally.\r\n'),
(498, 'Tepig', 'Tepig', 63, 45, 45, 45, 65, 45, 'none', NULL, 'Fire', '', 28, 'It can deftly dodge its foeâ€™s attacks while shooting firebal'),
(650, 'Chespin', 'Chespin', 61, 48, 65, 45, 56, 38, 'none', NULL, 'Grass', '', 0, 'The quills on its head are usually soft. When it flexes them'),
(651, 'Quilladin', 'Quilladin', 78, 56, 95, 58, 61, 57, 'none', NULL, 'Grass', '', 0, 'They strengthen their lower bodies by running into one anoth'),
(652, 'Chesnaught', 'Chesnaught', 107, 74, 122, 75, 88, 64, 'none', NULL, 'Grass', 'Fighting', 0, 'When it takes a defensive posture with its fists guarding it'),
(653, 'Fennekin', 'Fennekin', 45, 62, 40, 60, 40, 60, 'none', NULL, 'Fire', '', 0, 'As it walks, it munches on a twig in place of a snack. It in'),
(654, 'Braixen', 'Braixen', 59, 90, 58, 70, 59, 73, 'none', NULL, 'Fire', '', 0, 'When the twig is plucked from its tail, friction sets the tw'),
(655, 'Delphox', 'Delphox', 69, 114, 72, 100, 75, 104, 'none', NULL, 'Fire', 'Psychic', 0, 'Using psychic power, it generates a fiery vortex of 5,400 de'),
(656, 'Froakie', 'Froakie', 41, 62, 40, 44, 41, 71, 'none', NULL, 'Water', '', 0, 'It secretes flexible bubbles from its chest and back. The bu'),
(657, 'Frogadier', 'Frogadier', 63, 83, 52, 56, 54, 97, 'none', NULL, 'Water', '', 0, 'It can throw bubble-covered pebbles with precise control, hi'),
(658, 'Greninja', 'Greninja', 95, 103, 67, 71, 72, 122, 'none', NULL, 'Water', 'Dark', 0, 'It creates throwing stars out of compressed water. When it s'),
(659, 'Bunnelby', 'Bunnelby', 36, 32, 38, 36, 38, 57, 'none', NULL, 'Normal', '', 0, 'It has ears like shovels. Digging holes strengthens its ears'),
(660, 'Diggersby', 'Diggersby', 56, 50, 77, 77, 85, 78, 'none', NULL, 'Normal', 'Ground', 0, 'As powerful as an excavator, its ears can reduce dense bedro'),
(662, 'Fletchinder', 'Fletchinder', 73, 56, 55, 52, 62, 84, 'none', NULL, 'Fire', 'Flying', 0, 'The hotter the flame sac on its belly, the faster it can...'),
(663, 'Talonflame', 'Talonflame', 81, 74, 71, 69, 78, 126, 'none', NULL, 'Fire', 'Flying', 0, 'When attacking prey, it can reach speeds of up to 310 mph.'),
(664, 'Scatterbug', 'Scatterbug', 35, 27, 40, 25, 38, 35, 'none', NULL, 'Bug', '', 0, 'The powder that covers its body regulates its temperature.'),
(661, 'Fletchling', 'Fletchling', 81, 74, 71, 69, 78, 126, 'none', NULL, 'Fire', 'Flying', 0, 'When attacking prey, it can reach speeds of up to 310 mph.'),
(666, 'Vivillon', 'Vivillon', 52, 90, 50, 50, 80, 89, 'none', NULL, 'Bug', 'Flying', 0, 'Vivillon with many different patterns are found all over.'),
(667, 'Litleo', 'Litleo', 50, 73, 58, 54, 62, 72, 'none', NULL, 'Fire', 'Normal', 0, 'They set off on their own from their pride and live by them-'),
(668, 'Pyroar', 'Pyroar', 68, 109, 72, 66, 86, 106, 'none', NULL, 'Fire', 'Normal', 0, 'The male with the largest mane of fire is the leader of...'),
(669, 'Flab&eacute;b&eacute;', 'Flab&eacute;b&eacute;', 38, 61, 39, 79, 44, 42, 'none', NULL, 'Fairy', '', 0, 'It draws out and controls the hidden power of flowers.'),
(670, 'Floette', 'Floette', 45, 75, 47, 98, 54, 52, 'none', NULL, 'Fairy', '', 0, 'When the flowers of a well-tended flower bed bloom, it app-');
INSERT INTO `pokedex` (`id`, `name`, `nickname`, `attack`, `spattack`, `def`, `spdef`, `hp`, `speed`, `evolution`, `level`, `type1`, `type2`, `exp`, `Description`) VALUES
(671, 'Florges', 'Florges', 65, 112, 68, 154, 78, 75, 'none', NULL, 'Fairy', '', 0, 'In times long past, governors of castles would invite Florg-'),
(672, 'Skiddo', 'Skiddo', 65, 62, 48, 57, 66, 52, 'none', NULL, 'Grass', '', 0, 'Thought to be one of the first Pok&eacute;mon to live in harmony w-'),
(673, 'Gogoat', 'Gogoat', 100, 97, 62, 81, 123, 68, 'none', NULL, 'Grass', '', 0, 'They inhabit mountainous regions. The leader of the herd is-'),
(499, 'Pignite', 'Pignite', 93, 70, 55, 55, 90, 55, 'none', NULL, 'Fire', 'Fighting', 0, 'Whatever it eats becomes fuel for the flame in its stomach. When it is angered, the intensity of the flame increases.'),
(500, 'Emboar', 'Emboar', 123, 100, 65, 65, 110, 65, 'none', NULL, 'Fire', 'Fighting', 0, 'It can throw a fire punch by setting its fists on fire with its fiery chin. It cares deeply about its friends.'),
(501, 'Oshawott', 'Oshawott', 55, 63, 45, 45, 55, 45, 'none', NULL, 'Water', '', 0, 'The scalchop on its stomach is made from the same elements as claws. It detaches the scalchop for use as a blade.'),
(502, 'Dewott', 'Dewott', 75, 83, 60, 60, 75, 60, 'none', NULL, 'Water', '', 0, 'Scalchop techniques differ from one Dewott to another. It never neglects maintaining its scalchops.'),
(503, 'Samurott', 'Samurott', 100, 108, 85, 70, 95, 70, 'none', NULL, 'Water', '', 0, 'One swing of the sword incorporated in its armor can fell an opponent. A simple glare from one of them quiets everybody.'),
(504, 'Patrat', 'Patrat', 55, 35, 39, 39, 45, 42, 'none', NULL, 'Normal', '', 0, 'Using food stored in cheek pouches, they can keep watch for days. They use their tails to communicate with others.'),
(505, 'Watchog', 'Watchog', 85, 60, 69, 69, 60, 77, 'none', NULL, 'Normal', '', 0, 'When they see an enemy, their tails stand high, and they spit the seeds of berrries stored in their cheek pouches.'),
(506, 'Lillipup', 'Lillipup', 60, 25, 45, 45, 45, 55, 'none', NULL, 'Normal', '', 0, 'It faces strong opponents with great courage. But, when at a disadvantage in a fight, this intelligent Pok&eacute;mon flees.'),
(507, 'Herdier', 'Herdier', 80, 35, 65, 65, 65, 60, 'none', NULL, 'Normal', '', 0, 'It has black, cape-like fur that is very hard and decreases the amount of damage it receives.'),
(508, 'Stoutland', 'Stoutland', 100, 45, 90, 90, 85, 80, 'none', NULL, 'Normal', '', 0, 'Being wrapped in its long fur is so comfortable that a person would be fine even overnight on a wintry mountain.'),
(509, 'Purrloin', 'Purrloin', 50, 50, 37, 37, 41, 66, 'none', NULL, 'Dark', '', 0, 'They steal from people for fun, but their victims canâ€™t help but forgive them. Their deceptively cute act is perfect.'),
(510, 'Liepard', 'Liepard', 88, 88, 50, 50, 64, 106, 'none', NULL, 'Dark', '', 0, 'These Pok&eacute;mon vanish and appear unexpectedly. Many Trainers are drawn to their beautiful form and fur.'),
(511, 'Pansage', 'Pansage', 53, 53, 48, 48, 50, 64, 'none', NULL, 'Grass', '', 0, 'This Pok&eacute;mon dwells deep in the forest. Eating a leaf from its head whisks weariness away as if by magic.'),
(512, 'Simisage', 'Simisage', 98, 98, 63, 63, 75, 101, 'none', NULL, 'Grass', '', 0, 'It attacks enemies with strikes of its thorn-covered tail. This Pok&eacute;mon is wild tempered.'),
(513, 'Pansear', 'Pansear', 53, 53, 48, 48, 50, 64, 'none', NULL, 'Fire', '', 0, 'When it is angered, the temperature of its head tuft reaches 600&deg; F. It uses its tuft to roast berries.'),
(514, 'Simisear', 'Simisear', 98, 98, 63, 63, 75, 101, 'none', NULL, 'Fire', '', 0, 'It loves sweets because they become energy for the fire burning inside its body.'),
(515, 'Panpour', 'Panpour', 53, 53, 48, 48, 50, 64, 'none', NULL, 'Water', '', 0, 'The water stored inside the tuft on its head is full of nutrients. Plants that receive its water grow large.'),
(516, 'Simipour', 'Simipour', 98, 98, 63, 63, 75, 101, 'none', NULL, 'Water', '', 0, 'The tuft on its head holds water. When the level runs low, it replenishes the tuft by siphoning up water with its tail.'),
(517, 'Munna', 'Munna', 25, 67, 45, 55, 76, 24, 'none', NULL, 'Psychic', '', 0, 'Munna always float in the air. People whose dreams are eaten by them forget what the dreams had been about.'),
(518, 'Musharma', 'Musharma', 55, 107, 85, 95, 116, 29, 'none', NULL, 'Psychic', '', 0, 'The mist emanating from their foreheads is packed with the dreams of people and Pokemon.'),
(521, 'Unfezant', 'Unfezant', 105, 65, 80, 55, 80, 93, 'none', NULL, 'Normal', 'Flying', 0, 'Males swing their heads plumage to threaten opponents. The females flying abilities surpass those of the males.'),
(522, 'Blitzle', 'Blitzle', 60, 50, 32, 32, 45, 76, 'none', NULL, 'Electric', '', 0, 'Its mane shines when it discharges electricity. They use their flashing manes to communicate with one another.'),
(523, 'Zebztrika', 'Zebztrika', 100, 80, 63, 63, 75, 116, 'none', NULL, 'Electric', '', 0, 'They have lightning-like movements. When Zebstrika run at full speed, the sound of thunder reverberates.'),
(524, 'Roggenrola', 'Roggenrola', 75, 25, 85, 25, 55, 15, 'none', NULL, 'Rock', '', 0, 'Its ear is hexagonal in shape. Compressed underground, its body is as hard as steel.'),
(525, 'Boldore', 'Boldore', 105, 50, 105, 40, 70, 20, 'none', NULL, 'Rock', '', 0, 'When it overflows with power, the orange crystal on its body glows. It looks for underground water in caves.'),
(526, 'Gigalith', 'Gigalith', 135, 60, 130, 70, 85, 25, 'none', NULL, 'Rock', '', 0, 'Compressing the energy from its internal core lets it fire off an attack capable of blowing away a mountain.'),
(527, 'Woobat', 'Woobat', 45, 55, 43, 43, 55, 72, 'none', NULL, 'Psychic', 'Flying', 0, 'Its habitat is dark forests and caves. It emits ultrasonic waves from its nose to learn about its surroundings.'),
(528, 'Swoobat', 'Swoobat', 57, 77, 55, 55, 67, 114, 'none', NULL, 'Psychic', 'Flying', 0, 'It emits sound waves of various frequencies from its nose, including some powerful enough to destroy rocks.'),
(529, 'Drilbur', 'Drilbur', 85, 30, 40, 45, 60, 68, 'none', NULL, 'Ground', '', 0, 'It can dig through the ground at a speed of 30 mph. It could give a car running aboveground a good race.'),
(530, 'Excadrill', 'Excadrill', 135, 50, 60, 65, 110, 88, 'none', NULL, 'Ground', 'Steel', 0, 'It can help in tunnel construction. Its drill has evolved into steel strong enough to bore through iron plates.'),
(531, 'Audino', 'Audino', 60, 60, 86, 86, 103, 50, 'none', NULL, 'Normal', '', 0, 'It touches others with the feelers on its ears, using the sound of their heartbeats to tell how they are feeling.'),
(532, 'Timburr', 'Timburr', 80, 25, 55, 35, 75, 35, 'none', NULL, 'Fighting', '', 0, 'It fights by swinging a piece of lumber around. It is close to evolving when it can handle the lumber without difficulty.'),
(533, 'Gurdurr', 'Gurdurr', 105, 40, 85, 50, 85, 40, 'none', NULL, '', '', 0, 'This Pok&eacute;mon is so muscular and strongly built that even a group of wrestlers could not make it budge an inch.'),
(534, 'Conkeldurr', 'Conkeldurr', 140, 55, 95, 65, 105, 45, 'none', NULL, 'Fighting', '', 0, 'It is thought that Conkeldurr taught humans how to make concrete more than 2,000 years ago.'),
(535, 'Tympole', 'Tympole', 50, 50, 40, 40, 50, 64, 'none', NULL, 'Water', '', 0, 'They warn others of danger by vibrating their cheeks to create a high-pitched sound.'),
(536, 'Palpitoad', 'Palpitoad', 65, 65, 55, 55, 75, 69, 'none', NULL, 'Water', 'Ground', 0, 'When they vibrate the bumps on their heads, they can make waves in water or earthquake-like vibrations on land.'),
(537, 'Seismitoad', 'Seismitoad', 85, 85, 75, 75, 105, 74, 'none', NULL, 'Water', 'Ground', 0, 'They shoot paralyzing liquid from their head bumps. They use vibration to hurt their opponents.'),
(538, 'Throh', 'Throh', 100, 30, 85, 85, 120, 45, 'none', NULL, 'Fighting', '', 0, 'When it tightens its belt, it becomes stronger. Wild Throh use vines to weave their own belts.'),
(539, 'Sawk', 'Sawk', 125, 30, 75, 75, 75, 85, 'none', NULL, 'Fighting', '', 0, 'The sound of Sawk punching boulders and trees can be heard all the way from the mountains where they train.'),
(540, 'Sewaddle', 'Sewaddle', 53, 40, 70, 60, 45, 42, 'none', NULL, 'Bug', 'Grass', 0, 'Leavanny dress it in clothes they made for it when it hatched. It hides its head in its hood while it is sleeping.'),
(541, 'Swadloon', 'Swadloon', 63, 50, 90, 80, 55, 42, 'none', NULL, 'Bug', 'Grass', 0, 'Forests where Swadloon live have superb foliage because the nutrients they make from fallen leaves nourish the plant life.'),
(542, 'Leavanny', 'Leavanny', 103, 70, 80, 70, 75, 92, 'none', NULL, 'Bug', 'Grass', 0, 'Upon finding a small Pok&eacute;mon, it weaves clothing for it from leaves, using the cutters on its arms and sticky silk.'),
(543, 'Venipede', 'Venipede', 45, 30, 59, 39, 30, 57, 'none', NULL, 'Bug', 'Poison', 0, 'Its bite injects a potent poison, enough to paralyze large bird Pok&eacute;mon that try to prey on it.'),
(544, 'Whirlipede', 'Whirlipede', 55, 40, 99, 79, 40, 47, 'none', NULL, 'Bug', 'Poison', 0, 'Protected by a hard shell, it spins its body like a wheel and crashes furiously into its enemies.'),
(545, 'Scolipede', 'Scolipede', 90, 55, 89, 69, 60, 112, 'none', NULL, 'Bug', 'Poison', 0, 'With quick movements, it chases down its foes, attacking relentlessly with its horns until it prevails.'),
(546, 'Cottonee', 'Cottonee', 27, 37, 60, 50, 40, 66, 'none', NULL, 'Grass', 'Fairy', 0, 'When attacked, it escapes by shooting cotton from its body. The cotton serves as a decoy to distract the attacker.'),
(547, 'Whimsicott', 'Whimsicott', 67, 77, 85, 75, 60, 116, 'none', NULL, 'Grass', 'Fairy', 0, 'Like the wind, it can slip through any gap, no matter how small. It leaves balls of white fluff behind.'),
(548, 'Petilil', 'Petilil', 35, 70, 50, 50, 45, 30, 'none', NULL, 'Grass', '', 0, 'The leaves on its head are very bitter. Eating one of these leaves is known to refresh a tired body.'),
(549, 'Lilligant', 'Lilligant', 60, 110, 75, 75, 70, 90, 'none', NULL, 'Grass', '', 0, 'Even veteran Trainers face a challenge in getting its beautiful flower to bloom. This Pok&eacute;mon is popular with celebrities.'),
(550, 'Basculin', 'Basculin', 92, 80, 65, 55, 70, 98, 'none', NULL, 'Water', '', 0, 'Red and blue Basculin get along so poorly, theyâ€™ll start fighting instantly. These Pok&eacute;mon are very hostile.'),
(551, 'Sandile', 'Sandile', 72, 35, 35, 35, 50, 65, 'none', NULL, 'Ground', 'Dark', 0, 'They live buried in the sands of the desert. The sun-warmed sands prevent their body temperature from dropping.'),
(552, 'Krokorok', 'Krokorok', 82, 45, 45, 45, 60, 74, 'none', NULL, 'Ground', 'Dark', 0, 'They live in groups of a few individuals. Protective membranes shield their eyes from sandstorms.'),
(553, 'Krookodile', 'Krookodile', 117, 65, 70, 70, 95, 92, 'none', NULL, 'Ground', 'Dark', 0, 'They never allow prey to escape. Their jaws are so powerful, they can crush the body of an automobile.'),
(554, 'Darumaka', 'Darumaka', 90, 15, 45, 45, 70, 50, 'none', NULL, 'Fire', '', 0, 'When its internal fire is burning, it cannot calm down and it runs around. When the fire diminishes, it falls asleep.'),
(555, 'Darmanitan', 'Darmanitan', 140, 30, 55, 55, 105, 95, 'none', NULL, 'Fire', '', 0, 'Its internal fire burns at 2,500&deg; F, making enough power that it can destroy a dump truck with one punch.'),
(675, 'Pangoro', 'Pangoro', 124, 69, 78, 71, 95, 58, 'none', NULL, 'Fighting', 'Dark', 0, 'It charges ahead and bashes its opponents like a berserker, uncaring about any hits it might take.'),
(676, 'Furfrou', 'Furfrou', 80, 65, 60, 90, 75, 102, 'none', NULL, 'Normal', '', 0, 'Historically, in the Kalos region, these Pok&eacute;mon were the designated guardians of the king.'),
(677, 'Espurr', 'Espurr', 48, 63, 54, 60, 62, 68, 'none', NULL, 'Psychic', '', 0, 'The organ that emits its intense psychic power is sheltered by its ears to keep power from leaking out.'),
(678, 'Meowstic', 'Meowstic', 48, 83, 76, 81, 74, 104, 'none', NULL, 'Psychic', '', 0, 'The eyeball patterns on the interior of its ears emit psychic energy. It keeps the patterns tightly covered because that power is too immense.'),
(680, 'Doublade', 'Doublade', 110, 45, 150, 49, 59, 35, 'none', NULL, 'Steel', 'Ghost', 0, 'The complex attack patterns of its two swords are unstoppable, even for an opponent greatly accomplished at swordplay.'),
(681, 'Aegislash', 'Aegislash', 150, 150, 50, 50, 60, 60, 'none', NULL, 'Steel', 'Ghost', 0, ''),
(682, 'Spritzee', 'Spritzee', 52, 63, 60, 65, 78, 23, 'none', NULL, 'Fairy', '', 0, 'In the past, rather than using perfume, royal ladies carried a Spritzee that would waft a fragrance they liked.'),
(683, 'Aromatisse', 'Aromatisse', 72, 99, 72, 89, 101, 29, 'none', NULL, 'Fairy', '', 0, ''),
(684, 'Swirlix', 'Swirlix', 48, 59, 66, 57, 62, 49, 'none', NULL, 'Fairy', '', 0, 'Because it eats nothing but sweets, its fur is as sticky sweet as cotton candy.'),
(685, 'Slurpuff', 'Slurpuff', 80, 85, 86, 75, 82, 72, 'none', NULL, 'Fairy', '', 0, ''),
(686, 'Inkay', 'Inkay', 54, 37, 53, 46, 53, 45, 'none', NULL, 'Dark', 'Psychic', 0, 'Opponents who stare at the flashing of the light-emitting spots on its body become dazed and lose their will to fight.'),
(687, 'Malamar', 'Malamar', 92, 68, 88, 75, 86, 73, 'none', NULL, 'Dark', 'Psychic', 0, 'It lures its prey close with sypnotic motions, then wraps its tentacles around it before finishing it off with digestive fluids.'),
(688, 'Binacle', 'Binacle', 52, 39, 67, 56, 42, 50, 'none', NULL, 'Rock', 'Water', 0, 'They stretch and then contract, yanking their rocks along with them in bold hops. They eat seaweed that washes up on the shoreline.'),
(690, 'Skrelp', 'Skrelp', 60, 60, 60, 60, 50, 30, 'none', NULL, 'Poison', 'Water', 0, ''),
(691, 'Dragalge', 'Dragalge', 75, 97, 90, 123, 65, 44, 'none', NULL, 'Poison', 'Dragon', 0, ''),
(692, 'Clauncher', 'Clauncher', 53, 58, 62, 63, 50, 44, 'none', NULL, 'Water', '', 0, ''),
(693, 'Clawitzer', 'Clawitzer', 73, 120, 88, 89, 71, 59, 'none', NULL, 'Water', '', 0, 'Their enormous claws launch cannonballs of water powerful enough to pierce tanker hulls.'),
(694, 'Helioptile', 'Helioptile', 38, 61, 33, 43, 44, 70, 'none', NULL, 'Electric', 'Normal', 0, 'The frills on either side of its head have cells that generate electricity when exposed to sunlight.'),
(695, 'Heliolisk', 'Heliolisk', 55, 109, 52, 94, 62, 109, 'none', NULL, 'Electric', 'Normal', 0, ''),
(696, 'Tyrunt', 'Tyrunt', 89, 45, 77, 45, 58, 48, 'none', NULL, 'Rock', 'Dragon', 0, 'Its immense jaws have enough destructive force that it can chew up an automobile. It lived 100 million years ago.'),
(697, 'Tyrantrum', 'Tyrantrum', 121, 69, 119, 59, 82, 71, 'none', NULL, 'Rock', 'Dragon', 0, ''),
(698, 'Amaura', 'Amaura', 59, 67, 50, 63, 77, 46, 'none', NULL, 'Rock', 'Ice', 0, 'This calm Pok&eacute;mon lived in a cold land where there were no violent predators like Tyrantrum.'),
(699, 'Aurorus', 'Aurorus', 77, 99, 72, 92, 123, 58, 'none', NULL, 'Rock', 'Ice', 0, ''),
(700, 'Sylveon', 'Sylveon', 65, 110, 65, 130, 95, 60, 'none', NULL, 'Fairy', '', 0, 'It sends soothing aurra from its ribbonlike feelers to calm fights.'),
(519, 'Pidove', 'Pidove', 55, 36, 50, 30, 50, 43, 'none', NULL, 'Normal', 'Flying', 0, 'These PokÃ©mon live in cities. They are accustomed to people. Flocks often gather in parks and plazas.\r\n'),
(701, 'Hawlucha', 'Hawlucha', 92, 74, 75, 63, 78, 118, 'none', NULL, 'Fighting', 'Flying', 0, 'Although its body is small, its proficient fighting skills enable it to keep up with big bruisers like Machamp and Hariyama.'),
(702, 'Dedenne', 'Dedenne', 58, 81, 57, 67, 67, 101, 'none', NULL, 'Electric', 'Fairy', 0, ''),
(520, 'Tranquill', 'Tranquill', 77, 50, 62, 42, 62, 65, 'none', NULL, 'Normal', 'Flying', 0, 'It can return to its Trainer''s location regardless of the distance separating them.\r\n'),
(703, 'Carbink', 'Carbink', 50, 50, 150, 150, 50, 50, 'none', NULL, 'Rock', 'Fairy', 0, 'Born from the temperatures and pressures deep underground, it fires beams from the stone in its head.'),
(706, 'Goodra', 'Goodra', 100, 110, 70, 150, 90, 80, 'none', NULL, 'Dragon', '', 0, 'This very friendly Dragon-type Pok&eacute;mon will hug its beloved trainer, leaving that trainer covered in sticky slime'),
(707, 'Klefki', 'Klefki', 80, 80, 91, 87, 57, 75, 'none', NULL, 'Steel', 'Fairy', 0, 'These Key collectors threaten any attackers by fiercely jingling their keys at them.'),
(708, 'Phantump', 'Phantump', 70, 50, 48, 60, 43, 38, 'none', NULL, 'Ghost', 'Grass', 0, ''),
(710, 'Pumpkaboo', 'Pumpkaboo', 66, 44, 70, 55, 49, 51, 'none', NULL, 'Ghost', 'Grass', 0, ''),
(711, 'Gourgeist', 'Gourgeist', 90, 58, 122, 75, 65, 84, 'none', NULL, 'Ghost', 'Grass', 0, ''),
(713, 'Avalugg', 'Avalugg', 117, 44, 184, 46, 95, 28, 'none', NULL, 'Ice', '', 0, 'The way several Bergmite huddle on its back makes it look like an aircraft carrier made of ice.'),
(714, 'Noibat', 'Noibat', 30, 45, 35, 40, 40, 55, 'none', NULL, 'Flying', 'Dragon', 0, ''),
(715, 'Noivern', 'Noivern', 70, 97, 80, 80, 85, 123, 'none', NULL, 'Flying', 'Dragon', 0, ''),
(716, 'Xerneas', 'Xerneas', 131, 131, 95, 98, 126, 99, 'none', NULL, 'Fairy', '', 0, ''),
(717, 'Yveltal', 'Yveltal', 131, 131, 95, 98, 126, 99, 'none', NULL, 'Dark', 'Flying', 0, 'When its life comes to an end, it absorbs the life energy of every living thing and turns into a cacoon once more.'),
(719, 'Missingno', 'Missingno', 150, 100, 300, 100, 100, 100, 'none', NULL, 'Chuck Norris', NULL, 0, 'It''s a mofuckin glitch yo'),
(586, 'Sawsbuck', 'Sawsbuck', 100, 60, 70, 70, 80, 95, 'none', NULL, 'Normal', 'Grass', 0, 'They migrate according to the seasons. People can tell the season by looking at Sawsbuckâ€™s horns.'),
(587, 'Emolga', 'Emolga', 75, 75, 60, 60, 55, 103, 'none', NULL, 'Electric', 'Flying', 0, 'The energy made in its cheeksâ€™ electric pouches is stored inside its membrane and released while it is gliding.'),
(588, 'Karrablast', 'Karrablast', 75, 40, 45, 45, 50, 60, 'none', NULL, 'Bug', '', 0, 'These mysterious Pok&eacute;mon evolve when they receive electrical stimulation while they are in the same place as Shelmet.'),
(618, 'Stunfisk', 'Stunfisk', 66, 81, 84, 99, 109, 32, 'none', NULL, 'Electric', 'Ground', 0, 'It conceals itself in the mud of the seashore. Then it waits. When prey touch it, it delivers a jolt of electricity.'),
(589, 'Escavalier', 'Escavalier', 135, 60, 105, 105, 70, 20, 'none', NULL, 'Bug', 'Steel', 0, 'They fly around at high speed, striking with their pointed spears. Even when in trouble, they face opponents bravely.'),
(590, 'Foongus', 'Foongus', 55, 55, 45, 55, 69, 15, 'none', NULL, 'Grass', 'Poison', 0, 'It lures people in with its Pok&eacute; Ball pattern, then releases poison spores. Why it resembles a Pok&eacute; Ball is unknown.'),
(619, 'Mienfoo', 'Mienfoo', 85, 55, 50, 50, 45, 65, 'none', NULL, 'Fighting', '', 0, 'In fights, they dominate with onslaughts of flowing, continuous attacks. With their sharp claws, they cut enemies.'),
(591, 'Amoonguss', 'Amoonguss', 85, 85, 70, 80, 114, 30, 'none', NULL, 'Grass', 'Poison', 0, 'It lures prey close by dancing and waving its arm caps, which resemble Pok&eacute; Balls, in a swaying motion.'),
(592, 'Frillish', 'Frillish', 40, 65, 50, 85, 55, 40, 'none', NULL, 'Water', 'Ghost', 0, 'With its thin, veil-like arms wrapped around the body of its opponent, it sinks to the ocean floor.'),
(593, 'Jellicent', 'Jellicent', 60, 85, 70, 105, 100, 60, 'none', NULL, 'Water', 'Ghost', 0, 'The fate of the ships and crew that wander into Jellicentâ€™s habitat: all sunken, all lost, all vanished.'),
(620, 'Mienshao', 'Mienshao', 125, 95, 60, 60, 65, 105, 'none', NULL, 'Fighting', '', 0, 'They use the long fur on their arms as a whip to strike their opponents.'),
(595, 'Joltik', 'Joltik', 47, 57, 50, 50, 50, 65, 'none', NULL, 'Bug', 'Electric', 0, 'Joltik that live in cities have learned a technique for sucking electricity from the outlets in houses.'),
(621, 'Druddigon', 'Druddigon', 120, 60, 90, 90, 77, 48, 'none', NULL, 'Dragon', '', 0, 'It warms its body by absorbing sunlight with its wings. When its body temperature falls, it can no longer move.'),
(599, 'Klink', 'Klink', 55, 45, 70, 60, 40, 30, 'none', NULL, 'Steel', '', 0, 'The two minigears that mesh together are predetermined. Each will rebound from other minigears without meshing.'),
(622, 'Golett', 'Golett', 74, 35, 50, 50, 59, 35, 'none', NULL, 'Ground', 'Ghost', 0, 'The energy that burns inside it enables it to move, but no one has yet been able to identify this energy.'),
(601, 'Klinklang', 'Klinklang', 100, 70, 115, 85, 60, 90, 'none', NULL, 'Steel', '', 0, 'Its red core functions as an energy tank. It fires the charged energy through its spikes into an area.'),
(623, 'Golurk', 'Golurk', 124, 55, 80, 80, 89, 55, 'none', NULL, 'Ground', 'Ghost', 0, 'It is said that Golurk were ordered to protect people and Pok&eacute;mon by the ancient people who made them.'),
(603, 'Eelektrik', 'Eelektrik', 85, 75, 70, 70, 65, 40, 'none', NULL, 'Electric', '', 0, 'They coil around foes and shock them with electricity-generating organs that seem simply to be circular patterns.'),
(624, 'Pawniard', 'Pawniard', 85, 40, 70, 40, 45, 60, 'none', NULL, 'Dark', 'Steel', 0, 'Blades comprise this Pok&eacute;monâ€™s entire body. If battling dulls the blades, it sharpens them on stones by the river.'),
(625, 'Bisharp', 'Bisharp', 125, 60, 100, 70, 65, 70, 'none', NULL, 'Dark', 'Steel', 0, 'It leads a group of Pawniard. It battles to become the boss, but will be driven from the group if it loses.'),
(627, 'Rufflet', 'Rufflet', 83, 37, 50, 50, 70, 60, 'none', NULL, 'Normal', 'Flying', 0, 'They crush berries with their talons. They bravely stand up to any opponent, no matter how strong it is.'),
(626, 'Bouffalant', 'Bouffalant', 110, 40, 95, 95, 95, 55, 'none', NULL, 'Normal', '', 0, 'Their fluffy fur absorbs damage, even if they strike foes with a fierce headbutt.'),
(628, 'Braviary', 'Braviary', 123, 57, 75, 75, 100, 80, 'none', NULL, 'Normal', 'Flying', 0, 'The more scars they have, the more respect these brave soldiers of the sky get from their peers.'),
(629, 'Vullaby', 'Vullaby', 55, 45, 75, 65, 70, 60, 'none', NULL, 'Dark', 'Flying', 0, 'Its wings are too tiny to allow it to fly. As the time approaches for it to evolve, it discards the bones it was wearing.'),
(630, 'Mandibuzz', 'Mandibuzz', 65, 55, 105, 95, 110, 80, 'none', NULL, 'Dark', 'Flying', 0, 'It makes a nest out of bones it finds. It grabs weakened prey in its talons and hauls it to its nest of bones.'),
(631, 'Heatmor', 'Heatmor', 97, 105, 66, 66, 85, 65, 'none', NULL, 'Fire', '', 0, 'It breathes through a hole in its tail while it burns with an internal fire. Durant is its prey.'),
(632, 'Durant', 'Durant', 109, 48, 112, 48, 58, 109, 'none', NULL, 'Bug', 'Steel', 0, 'Durant dig nests in mountains. They build their complicated, interconnected tunnels into mazes.'),
(633, 'Deino', 'Deino', 65, 45, 50, 50, 52, 38, 'none', NULL, 'Dark', 'Dragon', 0, 'It tends to bite everything, and it is not a picky eater. Approaching it carelessly is dangerous.'),
(634, 'Zweilous', 'Zweilous', 85, 65, 70, 70, 72, 58, 'none', NULL, 'Dark', 'Dragon', 0, 'After it has eaten up all the food in its territory, it moves to another area. Its two heads do not get along.'),
(635, 'Hydreigon', 'Hydreigon', 105, 125, 90, 90, 92, 98, 'none', NULL, 'Dark', 'Dragon', 0, 'The heads on their arms do not have brains. They use all three heads to consume and destroy everything.'),
(636, 'Larvesta', 'Larvesta', 85, 50, 55, 55, 55, 60, 'none', NULL, 'Bug', 'Fire', 0, 'This Pok&eacute;mon was believed to have been born from the sun. When it evolves, its entire body is engulfed in flames.'),
(569, 'Garbodor', 'Garbodor', 95, 60, 82, 82, 80, 75, 'none', NULL, 'Poison', '', 0, 'It clenches opponents with its left arm and finishes them off with foul-smelling poison gas belched from its mouth.'),
(637, 'Volcarona', 'Volcarona', 60, 135, 65, 105, 85, 100, 'none', NULL, 'Bug', 'Fire', 0, 'When volcanic ash darkened the atmosphere, it is said that Volcaronaâ€™s fire provided a replacement for the sun.'),
(638, 'Cobalion', 'Cobalion', 90, 90, 129, 72, 91, 108, 'none', NULL, 'Steel', 'Fighting', 0, 'This legendary Pok&eacute;mon battled against humans to protect Pok&eacute;mon. Its personality is calm and composed.'),
(575, 'Gothorita', 'Gothorita', 45, 75, 70, 85, 60, 55, 'none', NULL, 'Psychic', '', 0, 'They use hypnosis to control people and Pok&eacute;mon. Tales of Gothorita leading people astray are told in every corner.'),
(639, 'Terrakion', 'Terrakion', 129, 72, 90, 90, 91, 108, 'none', NULL, 'Rock', 'Fighting', 0, 'This Pok&eacute;mon came to the defense of Pok&eacute;mon that had lost their homes in a war among humans.'),
(640, 'Virizion', 'Virizion', 90, 90, 72, 129, 91, 108, 'none', NULL, 'Grass', 'Fighting', 0, 'This Pok&eacute;mon fought humans in order to protect its friends. Legends about it continue to be passed down.'),
(641, 'Tornadus', 'Tornadus', 115, 125, 70, 80, 79, 111, 'none', NULL, 'Flying', '', 0, 'The lower half of its body is wrapped in a cloud of energy. It zooms through the sky at 200 mph.'),
(581, 'Swanna', 'Swanna', 87, 87, 63, 63, 75, 98, 'none', NULL, 'Water', 'Flying', 0, 'Swanna start to dance at dusk. The one dancing in the middle is the leader of the flock.'),
(642, 'Thundurus', 'Thundurus', 115, 125, 70, 80, 79, 111, 'none', NULL, 'Electric', 'Flying', 0, 'Countless charred remains mar the landscape of places through which Thundurus has passed.'),
(556, 'Maractus', 'Maractus', 86, 106, 67, 67, 75, 60, 'none', NULL, 'Grass', '', 0, 'When it moves rhythmically, it makes a sound similar to maracas, making the surprised Pok&eacute;mon flee.'),
(643, 'Reshiram', 'Reshiram', 120, 150, 100, 120, 110, 90, 'none', NULL, 'Dragon', 'Fire', 0, 'This Pok&eacute;mon appears in legends. It sends flames into the air from its tail, burning up everything around it.'),
(644, 'Zekrom', 'Zekrom', 150, 120, 120, 100, 100, 90, 'none', NULL, 'Dragon', 'Electric', 0, 'Concealing itself in lightning clouds, it flies throughout the Unova region. It creates electricity in its tail.'),
(557, 'Dwebble', 'Dwebble', 65, 35, 85, 35, 50, 55, 'none', NULL, 'Bug', 'Rock', 0, 'When it finds a stone of a suitable size, it secretes a liquid from its mouth to open up a hole to crawl into.'),
(645, 'Landorus', 'Landorus', 125, 115, 90, 80, 89, 101, 'none', NULL, 'Ground', 'Flying', 0, 'The energy that comes pouring from its tail increases the nutrition in the soil, making crops grow to great size.'),
(559, 'Scaggy', 'Scaggy', 75, 35, 70, 70, 50, 48, 'none', NULL, 'Dark', 'Fighting', 0, 'Proud of its sturdy skull, it suddenly headbutts everything, but its weight makes it unstable, too.'),
(646, 'Kyurem', 'Kyurem', 130, 130, 90, 90, 125, 95, 'none', NULL, 'Dragon', 'Ice', 0, 'It generates a powerful, freezing energy inside itself, but its body became frozen when the energy leaked out.'),
(560, 'Scrafty', 'Scrafty', 95, 45, 115, 115, 60, 58, 'none', NULL, 'Dark', 'Fighting', 0, 'It pulls up its shed skin to protect itself while it kicks. The bigger the crest, the more respected it is.'),
(647, 'Keldeo', 'Keldeo', 72, 129, 90, 90, 91, 108, 'none', NULL, 'Water', 'Fighting', 0, 'By blasting water from its hooves, it can glide across water. It excels at using leg moves while battling.'),
(648, 'Meloetta', 'Meloetta', 77, 128, 77, 128, 100, 90, 'none', NULL, 'Normal', 'Psychic', 0, 'Its melodies are sung with a special vocalization method that can control the feelings of those who hear it.'),
(561, 'Sigilyph', 'Sigilyph', 58, 103, 80, 80, 72, 97, 'none', NULL, 'Psychic', 'Flying', 0, 'The guardians of an ancient city, they always fly the same route while keeping watch for invaders.'),
(649, 'Genesect', 'Genesect', 120, 120, 95, 95, 71, 99, 'none', NULL, 'Bug', 'Steel', 0, 'Over 300 million years ago, it was feared as the strongest of hunters. It has been modified by Team Plasma.'),
(562, 'Yamask', 'Yamask', 30, 55, 85, 65, 38, 30, 'none', NULL, 'Ghost', '', 0, 'These Pok&eacute;mon arose from the spirits of people interred in graves. Each retains memories of its former life.'),
(563, 'Cofagrigus', 'Cofagrigus', 50, 95, 145, 105, 58, 30, 'none', NULL, 'Ghost', '', 0, 'Grave robbers who mistake them for real coffins and get too close end up trapped inside their bodies.'),
(564, 'Tirtouga', 'Tirtouga', 78, 53, 103, 45, 54, 22, 'none', NULL, 'Water', 'Rock', 0, 'This Pok&eacute;mon was restored from a fossil. It swam skillfully and dove to depths beyond half a mile.'),
(566, 'Archen', 'Archen', 112, 74, 45, 45, 55, 70, 'none', NULL, 'Rock', 'Flying', 0, 'It was revived from an ancient fossil. Not able to fly, it lived in treetops and hopped from one branch to another.'),
(567, 'Archeops', 'Archeops', 140, 112, 65, 65, 75, 110, 'none', NULL, 'Rock', 'Flying', 0, 'It runs better than it flies. It takes off into the sky by running at a speed of 25mph.'),
(568, 'Trubbish', 'Trubbish', 50, 40, 62, 62, 50, 65, 'none', NULL, 'Poison', '', 0, 'Wanting more garbage, they follow people who litter. They always belch poison gas.'),
(570, 'Zorua', 'Zorua', 65, 80, 40, 40, 40, 65, 'none', NULL, 'Dark', '', 0, 'It changes so it looks just like its foe, tricks it, and then uses that opportunity to flee.'),
(571, 'Zoroark', 'Zoroark', 105, 120, 60, 60, 60, 105, 'none', NULL, 'Dark', '', 0, 'Stories say those tried to catch Zoroark were trapped in an illusion and punished.'),
(572, 'Minccino', 'Minccino', 50, 40, 40, 40, 55, 75, 'none', NULL, 'Normal', '', 0, 'Minccino greet each other by grooming one another thoroughly with their tails.'),
(577, 'Solosis', 'Solosis', 30, 105, 40, 50, 45, 20, 'none', NULL, 'Psychic', '', 0, 'Because their bodies are enveloped in a special liquid, they are fine in any environment, no matter how severe.'),
(578, 'Duosion', 'Duosion', 40, 125, 50, 60, 65, 30, 'none', NULL, 'Psychic', '', 0, 'When their two divided brains think the same thoughts, their psychic power is maximized.'),
(579, 'Reuniclus', 'Reuniclus', 65, 125, 75, 85, 110, 30, 'none', NULL, 'Psychic', '', 0, 'They use psychic power to control their arms, which are made of a special liquid. They can crush boulders physically.'),
(580, 'Ducklett', 'Ducklett', 44, 44, 50, 50, 62, 55, 'none', NULL, 'Water', 'Flying', 0, 'They are better at swimming than flying, and they happily eat their favorite food, peat moss, as they dive underwater.'),
(582, 'Vanillite', 'Vanillite', 50, 65, 50, 60, 36, 44, 'none', NULL, 'Ice', '', 0, 'Theoretically, this Pok&eacute;mon formed from icicles bathed in energy from the morning sun. Their breath is -58 F.'),
(583, 'Vanillish', 'Vanillish', 65, 90, 65, 75, 51, 59, 'none', NULL, 'Ice', '', 0, 'They cool down the surrounding air and create ice particles, which they use to freeze their foes.'),
(584, 'Vanilluxe', 'Vanilluxe', 95, 110, 85, 95, 71, 75, 'none', NULL, 'Ice', '', 0, 'Swallowing large amounts of water, they make snow clouds inside their bodies and, when angry, cause violent blizzards.'),
(585, 'Deerling', 'Deerling', 60, 40, 50, 50, 60, 75, 'none', NULL, 'Normal', 'Grass', 0, 'Their colouring changes according to the seasons and can be slightly affected by the temperature and humidity as well.'),
(614, 'Beartic', 'Beartic', 110, 70, 80, 80, 95, 50, 'none', NULL, 'Ice', '', 0, 'It freezes its breath to create fangs and claws of ice to fight with. Cold northern areas are its habitat.'),
(615, 'Cryogonal', 'Cryogonal', 50, 95, 30, 135, 70, 105, 'none', NULL, 'Ice', '', 0, 'They are born in snow clouds. They use chains made of ice crystals to capture prey.'),
(616, 'Shelmet', 'Shelmet', 40, 40, 85, 65, 50, 25, 'none', NULL, 'Bug', '', 0, 'When it and Karrablast are together, and both receive electrical stimulation, they both evolve.'),
(617, 'Accelgor', 'Accelgor', 70, 100, 40, 60, 80, 145, 'none', NULL, 'Bug', '', 0, 'Having removed its heavy shell, it becomes very light and can fight with ninja-like movements.'),
(594, 'Alomomola', 'Alomomola', 75, 40, 80, 45, 165, 65, 'none', NULL, 'Water', '', 0, 'It gently holds injured and weak Pok&eacute;mon in its fins. Its special membrane heals their wounds.'),
(596, 'Galvantula', 'Galvantula', 77, 97, 60, 60, 70, 108, 'none', NULL, 'Bug', 'Electric', 0, 'It creates barriers from electrified silk that stun foes. This works as a weapon as well as a defense.'),
(705, 'Sliggoo', 'Sliggoo', 75, 83, 53, 113, 68, 60, 'none', NULL, 'Dragon', '', 0, ''),
(597, 'Ferroseed', 'Ferroseed', 50, 24, 91, 86, 44, 10, 'none', NULL, 'Grass', 'Steel', 0, 'It absorbs the iron it finds in the rock while clinging to the ceiling. It shoots spikes when in danger.'),
(598, 'Ferrothorn', 'Ferrothorn', 94, 54, 131, 116, 74, 29, 'none', NULL, 'Grass', 'Steel', 0, 'By swinging around its three spiky feelers and shooting spikes, it can obliterate an opponent.'),
(674, 'Pancham', 'Pancham', 82, 46, 62, 48, 67, 43, 'none', NULL, 'Fighting', '', 0, ''),
(679, 'Honedge', 'Honedge', 80, 35, 100, 37, 45, 28, 'none', NULL, 'Steel', 'Ghost', 0, ''),
(600, 'Klang', 'Klang', 80, 70, 95, 85, 60, 50, 'none', NULL, 'Steel', '', 0, 'A minigear and big gear comprise its body. If the minigear it launches at a foe doesnâ€™t return, it will die.'),
(689, 'Barbaracle', 'Barbaracle', 105, 54, 115, 86, 72, 68, 'none', NULL, 'Rock', 'Water', 0, ''),
(602, 'Tynamo', 'Tynamo', 55, 45, 40, 40, 35, 60, 'none', NULL, 'Electric', '', 0, ''),
(704, 'Goomy', 'Goomy', 50, 55, 35, 75, 45, 40, 'none', NULL, 'Dragon', '', 0, ''),
(604, 'Eelektross', 'Eelektross', 115, 105, 80, 80, 85, 50, 'none', NULL, 'Electric', '', 0, ''),
(709, 'Trevenant', 'Trevenant', 110, 65, 76, 82, 85, 56, 'none', NULL, 'Ghost', 'Grass', 0, ''),
(605, 'Elgyem', 'Elgyem', 55, 85, 55, 55, 55, 30, 'none', NULL, 'Psychic', '', 0, ''),
(606, 'Beheeyem', 'Beheeyem', 75, 125, 75, 95, 75, 40, 'none', NULL, 'Psychic', '', 0, ''),
(712, 'Bergmite', 'Bergmite', 69, 32, 85, 35, 55, 28, 'none', NULL, 'Ice', '', 0, ''),
(718, 'Zygarde', 'Zygarde', 100, 81, 121, 95, 108, 95, 'none', NULL, 'Dragon', 'Ground', 0, ''),
(607, 'Litwick', 'Litwick', 30, 65, 55, 55, 50, 20, 'none', NULL, 'Ghost', 'Fire', 0, ''),
(608, 'Lampent', 'Lampent', 40, 95, 60, 60, 60, 55, 'none', NULL, 'Ghost', 'Fire', 0, ''),
(609, 'Chandelure', 'Chandelure', 55, 145, 90, 90, 60, 80, 'none', NULL, 'Ghost', 'Fire', 0, ''),
(610, 'Axew', 'Axew', 87, 30, 60, 40, 46, 57, 'none', NULL, 'Dragon', '', 0, ''),
(611, 'Fraxure', 'Fraxure', 117, 40, 70, 50, 66, 67, 'none', NULL, 'Dragon', '', 0, ''),
(612, 'Haxorus', 'Haxorus', 147, 60, 90, 70, 76, 97, 'none', NULL, 'Dragon', '', 0, ''),
(613, 'Cubchoo', 'Cubchoo', 70, 60, 40, 40, 55, 40, 'none', NULL, 'Ice', '', 0, ''),
(558, 'Crustle', 'Crustle', 95, 65, 125, 75, 70, 45, 'none', NULL, 'Bug', 'Rock', 0, ''),
(565, 'Carracosta', 'Carracosta', 108, 83, 133, 65, 74, 32, 'none', NULL, 'Water', 'Rock', 0, ''),
(573, 'Cinccino', 'Cinccino', 95, 65, 60, 60, 75, 115, 'none', NULL, 'Normal', '', 0, ''),
(574, 'Gothita', 'Gothita', 30, 55, 50, 65, 45, 45, 'none', NULL, 'Psychic', '', 0, ''),
(576, 'Gothitelle', 'Gothitelle', 55, 95, 95, 110, 70, 65, 'none', NULL, 'Psychic', '', 0, ''),
(999, 'Oshachu', 'Oshachu', 60, 60, 60, 60, 60, 60, 'none', NULL, 'Water', 'Electric', 0, ''),
(800, 'Derek', 'Derek', 90, 90, 90, 90, 90, 90, 'none', NULL, 'Bug', 'Rock', 0, ''),
(835, 'Clive', 'Clive', 100, 100, 100, 100, 100, 100, 'none', NULL, 'Ghost', 'Fire', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `pokemon`
--

CREATE TABLE IF NOT EXISTS `pokemon` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `pokedex_id` int(99) NOT NULL,
  `original_owner` int(60) NOT NULL,
  `owner_id` int(99) NOT NULL,
  `nickname` varchar(41) NOT NULL,
  `type` int(1) NOT NULL DEFAULT '1',
  `experience` int(255) NOT NULL DEFAULT '295',
  `level` int(99) NOT NULL DEFAULT '5',
  `gender` varchar(20) NOT NULL DEFAULT 'Male',
  `price` int(255) NOT NULL,
  `move_slot_1` int(99) NOT NULL DEFAULT '1',
  `move_slot_2` int(99) NOT NULL DEFAULT '2',
  `move_slot_3` int(99) NOT NULL DEFAULT '3',
  `move_slot_4` int(99) NOT NULL DEFAULT '4',
  `slot` int(1) NOT NULL DEFAULT '7',
  `item` int(11) NOT NULL DEFAULT '0',
  `attack` bigint(20) NOT NULL DEFAULT '0',
  `defense` bigint(20) NOT NULL DEFAULT '0',
  `hp` bigint(20) NOT NULL DEFAULT '0',
  `speed` bigint(60) NOT NULL,
  `spattack` bigint(60) NOT NULL,
  `spdeffense` bigint(60) NOT NULL,
  `status` int(3) NOT NULL DEFAULT '1',
  `hapiness` int(60) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `progress`
--

CREATE TABLE IF NOT EXISTS `progress` (
  `Completed` bigint(255) NOT NULL,
  `Total` bigint(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `promo`
--

CREATE TABLE IF NOT EXISTS `promo` (
  `username` varchar(60) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `promos`
--

CREATE TABLE IF NOT EXISTS `promos` (
  `promo_id` int(11) NOT NULL AUTO_INCREMENT,
  `pokedex_id` bigint(60) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type_id` int(1) NOT NULL,
  `type_name` varchar(40) NOT NULL,
  `price` int(11) NOT NULL,
  PRIMARY KEY (`promo_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE IF NOT EXISTS `reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(30) NOT NULL,
  `reported_by` varchar(30) NOT NULL,
  `report` varchar(255) NOT NULL,
  `time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `safarizone`
--

CREATE TABLE IF NOT EXISTS `safarizone` (
  `username` varchar(255) NOT NULL,
  `points` bigint(255) NOT NULL,
  `balls` bigint(60) NOT NULL DEFAULT '100000'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `staffa`
--

CREATE TABLE IF NOT EXISTS `staffa` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `user` varchar(255) NOT NULL,
  `appeal` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `ticket`
--

CREATE TABLE IF NOT EXISTS `ticket` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` text NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `topicreplies`
--

CREATE TABLE IF NOT EXISTS `topicreplies` (
  `topicid` int(25) NOT NULL,
  `postid` int(25) NOT NULL AUTO_INCREMENT,
  `poster` text NOT NULL,
  `avatar` text NOT NULL,
  `id` int(25) NOT NULL,
  `comment` text NOT NULL,
  PRIMARY KEY (`postid`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `totals`
--

CREATE TABLE IF NOT EXISTS `totals` (
  `1` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `trades`
--

CREATE TABLE IF NOT EXISTS `trades` (
  `trade_id` int(11) NOT NULL AUTO_INCREMENT,
  `starter_id` int(11) NOT NULL,
  `starter_pokemon` text,
  `partner_id` int(11) NOT NULL,
  `partner_pokemon` text,
  `status` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`trade_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `types`
--

CREATE TABLE IF NOT EXISTS `types` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `name` varchar(40) NOT NULL,
  `attack` int(2) NOT NULL DEFAULT '0',
  `defense` int(2) NOT NULL DEFAULT '0',
  `speed` int(2) NOT NULL DEFAULT '0',
  `hp` int(2) NOT NULL DEFAULT '0',
  `spattack` int(2) NOT NULL DEFAULT '0',
  `spdeffense` int(2) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `types`
--

INSERT INTO `types` (`id`, `name`, `attack`, `defense`, `speed`, `hp`, `spattack`, `spdeffense`) VALUES
(1, 'Normal', 0, 0, 0, 0, 0, 0),
(2, 'Shiny', 2, 2, 2, 5, 2, 2),
(3, 'Ancient', 5, 5, 5, 2, 5, 5),
(4, 'Golden', 8, 8, 8, 8, 8, 8),
(5, 'Rainbow', 10, 10, 10, 10, 10, 10),
(6, 'Legion', 15, 15, 15, 15, 15, 15);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(60) NOT NULL DEFAULT '',
  `password` varchar(60) NOT NULL DEFAULT '',
  `gender` varchar(20) NOT NULL DEFAULT 'Male',
  `email` varchar(25) NOT NULL DEFAULT 'no-email@none.com',
  `title` varchar(25) NOT NULL DEFAULT 'Trainer',
  `signature` text NOT NULL,
  `money` bigint(60) NOT NULL DEFAULT '1000',
  `rank` int(1) NOT NULL DEFAULT '1',
  `avatar` varchar(120) NOT NULL DEFAULT 'http://pokemonlegion.x10.mx/128.png',
  `level` bigint(60) NOT NULL DEFAULT '0',
  `mg_coins` bigint(60) NOT NULL DEFAULT '500',
  `reason` text NOT NULL,
  `experience` bigint(255) NOT NULL DEFAULT '0',
  `style` int(5) NOT NULL DEFAULT '1',
  `rankpost` varchar(100) NOT NULL DEFAULT 'Member',
  `ip` varchar(60) NOT NULL,
  `last_active` varchar(255) NOT NULL,
  `page` varchar(60) NOT NULL,
  `hideout` int(1) NOT NULL DEFAULT '0',
  `rules` varchar(25) NOT NULL DEFAULT 'No',
  `battle` int(80) NOT NULL,
  `banned_by` varchar(60) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 PACK_KEYS=1 AUTO_INCREMENT=1 ;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
