<?php


// Shorthand auto initializer for email access
$__email = false;
function email() {
	global $__email;
	if(!$__email) {
		include_once("classes/helpers/email.class.php");
		$__email = new EmailGateway();
	}
	return $__email;
}
// Deprecated, keep until it has been cleaned out
function mailer() {
	return email();
}


// Shorthand auto initializer for DOM
$__dom = false;
function DOM() {
	global $__dom;
	if(!$__dom) {
		include_once("classes/helpers/dom.class.php");
		$__dom = new DOM();
	}
	return $__dom;
}

function model($itemtype) {
	return items()->typeObject($itemtype);
}


$__shop = false;
function shop() {
	global $__shop;
	if(!$__shop) {
		include_once("classes/shop/shop.core.class.php");
		include_once("classes/shop/shop.class.php");
		$__shop = new Shop();
	}
	return $__shop;
}

$__supershop = false;
function supershop() {
	global $__supershop;
	if(!$__supershop) {
		shop();
		include_once("classes/shop/supershop.class.php");
		include_once("classes/shop/supershop.core.class.php");
		$__supershop = new SuperShop();
	}
	return $__supershop;
}
$__member = false;
function member() {
	global $__member;
	if(!$__member) {
		include_once("classes/member/member.core.class.php");
		include_once("classes/member/member.class.php");
		$__member = new Member();
	}
	return $__member;
}

$__supermember = false;
function supermember() {
	global $__supermember;
	if(!$__supermember) {
		include_once("classes/member/supermember.class.php");
		include_once("classes/member/supermember.core.class.php");
		$__supermember = new SuperMember();
	}
	return $__supermember;
}


$__superuser = false;
function superuser() {
	global $__superuser;
	if(!$__superuser) {
		include_once("classes/users/superuser.class.php");
		include_once("classes/users/superuser.core.class.php");
		$__superuser = new SuperUser();
	}
	return $__superuser;
}

// Shorthand auto initializer for payment access
$__payment = false;
function payment() {
	global $__payment;
	if(!$__payment) {
		include_once("classes/helpers/payment.class.php");
		$__payment = new PaymentGateway();
	}
	return $__payment;
}
// Deprecated, keep until it has been cleaned out
function payments() {
	return payment();
}

// Shorthand auto initializer for qr code generator access
$__qrcode = false;
function qrcode() {
	global $__qrcode;
	if(!$__qrcode) {
		include_once("classes/helpers/qr_codes.class.php");
		$__qrcode = new QrCodesGateway();
	}
	return $__qrcode;
}
// Deprecated, keep until it has been cleaned out
function qr_codes() {
	return qrcode();
}

// Shorthand auto initializer for sms gateway access
$__sms = false;
function sms() {
	global $__sms;
	if(!$__sms) {
		include_once("classes/helpers/sms.class.php");
		$__sms = new SMSGateway();
	}
	return $__sms;
}

// Shorthand auto initializer for instantmessage gateway access
$__instantmessage = false;
function instantmessage() {
	global $__instantmessage;
	if(!$__instantmessage) {
		include_once("classes/helpers/instantmessage.class.php");
		$__instantmessage = new InstantMessageGateway();
	}
	return $__instantmessage;
}

// Shorthand auto initializer for fraudprotection gateway access
$__fraudprotection = false;
function fraudprotection() {
	global $__fraudprotection;
	if(!$__fraudprotection) {
		include_once("classes/helpers/fraudprotection.class.php");
		$__fraudprotection = new FraudProtectionGateway();
	}
	return $__fraudprotection;
}

// curl
$__curl = false;
function curl() {
	global $__curl;
	if(!$__curl) {
		include_once("classes/helpers/curl.class.php");
		$__curl = new CurlRequest();
	}
	return $__curl;
}

// Shorthand auto initializer for performance access
$__perf = false;
function perf() {
	global $__perf;
	if(!$__perf) {
		include_once("classes/helpers/performance.class.php");
		$__perf = new Performance();
	}
	return $__perf;
}



// SYSTEM MODULES

// testing these for ease of use
function page() {
	global $page;
	return $page;
}

function HTML() {
	global $HTML;
	return $HTML;
}
function items() {
	global $__items;
	if(!$__items) {
		include_once("classes/items/items.core.class.php");
		include_once("classes/items/items.class.php");
		$__items = new Items();
	}
	return $__items;
}

function systemdata() {
	global $__system;
	if(!$__system) {
		include_once("classes/system/system.class.php");
		$__system = new System();
	}
	return $__system;
}


$__navigation = false;
function navigation() {
	global $__navigation;
	if(!$__navigation) {
		include_once("classes/system/navigation.class.php");
		$__navigation = new Navigation();
	}
	return $__navigation;
}


$__module = false;
function module() {
	global $__module;
	if(!$__module) {
		include_once("classes/system/module.class.php");
		$__module = new Module();
	}
	return $__module;
}


$__filesystem = false;
function filesystem() {
	global $__filesystem;
	if(!$__filesystem) {
		include_once("classes/helpers/filesystem.class.php");
		$__filesystem = new FileSystem();
	}
	return $__filesystem;
}


// Shorthand auto initializer for security access
$__security = false;
function security() {
	global $__security;
	if(!$__security) {
		include_once("classes/system/security.class.php");
		$__security = new Security();
	}
	return $__security;
}

// Shorthand auto initializer for log access
$__logger = false;
function logger() {
	global $__logger;
	if(!$__logger) {
		include_once("classes/system/log.class.php");
		$__logger = new Log();
	}
	return $__logger;
}

// Shorthand auto initializer for message access
$__message = false;
function message() {
	global $__message;
	if(!$__message) {
		include_once("classes/system/message.class.php");
		$__message = new Message();
	}
	return $__message;
}

// Shorthand auto initializer for message access
$__upgrade = false;
function upgrade() {
	global $__upgrade;
	if(!$__upgrade) {
		include_once("classes/system/upgrade.class.php");
		include_once("classes/system/upgrade.core.class.php");
		$__upgrade = new Upgrade();
	}
	return $__upgrade;
}

// Shorthand auto initializer for session access
$__session = false;
function session() {
	global $__session;
	if(!$__session) {
		include_once("classes/system/session.class.php");
		$__session = new Session();
	}
	return $__session;
}

// Shorthand auto initializer for cache access
$__cache = false;
function cache() {
	global $__cache;
	if(!$__cache) {
		include_once("classes/system/cache.class.php");
		$__cache = new Cache();
	}
	return $__cache;
}

// Shorthand auto initializer for admin access
$__admin = false;
function admin() {
	global $__admin;
	if(!$__admin) {
		include_once("classes/system/admin.class.php");
		$__admin = new Admin();
	}
	return $__admin;
}

// Shorthand auto initializer for Image class access
$__image = false;
function image() {
	global $__image;
	if(!$__image) {
		include_once("classes/helpers/image.class.php");
		$__image = new Image();
	}
	return $__image;
}
// Shorthand auto initializer for Video class access
$__video = false;
function video() {
	global $__video;
	if(!$__video) {
		include_once("classes/helpers/video.class.php");
		$__video = new Video();
	}
	return $__video;
}
// Shorthand auto initializer for Audio class access
$__audio = false;
function audio() {
	global $__audio;
	if(!$__audio) {
		include_once("classes/helpers/audio.class.php");
		$__audio = new Audio();
	}
	return $__audio;
}

