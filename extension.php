<?php
if (!defined("INDEXED")) exit;

$reCAPTCHA_plugin = getExtensionName(__DIR__);

function drawReCAPTCHA(&$args) {
    global $extension_config,$reCAPTCHA_plugin;
    $args[1] = "<script src='https://www.google.com/recaptcha/api.js' async defer></script><div style='display: inline-block;'><div class='g-recaptcha' data-sitekey='" . $extension_config[$reCAPTCHA_plugin]["site_key"] . "'></div></div>";
}

function checkReCAPTCHA(&$args) {
    global $extension_config,$reCAPTCHA_plugin;
    $args[2] = false;
    $recaptcha = $_POST['g-recaptcha-response'];

    $url = 'https://www.google.com/recaptcha/api/siteverify?secret='
          . $extension_config[$reCAPTCHA_plugin]["secret_key"] . '&response=' . $recaptcha;

    $response = file_get_contents($url);
    $response = json_decode($response);

    if ($response->success == true) $args[2] = true;
}

function drawReCAPTCHAForm(&$args) {
    global $lang;
    $args[0] = "<br/><div class='forminput'><label>" . $lang["register.Captcha"] . "</label></div>";
    $args[0] .=  "<small class='captchalabel'>&#xfeff;</small>";
}

hook("beforeDrawCaptcha","drawReCAPTCHA");
hook("beforeReturnCompareCaptcha","checkReCAPTCHA");
hook("beforeDrawCaptchaForm","drawReCAPTCHAForm");
?>
