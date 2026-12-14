<?php

const HOST_PATH = "https://timely-maroon-ostrich-23.hostingersite.com/";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $env = parse_ini_file('.env');

  $apiToken = $env["API_TOKEN"];

  $data = [
    "chat_id" => $env["CHAT_ID"],
    "text" => "message: " . $_POST["message"] . "\n contact: " . $_POST["contact"] . "\n name: " . $_POST["name"]
  ];

  $response = file_get_contents("https://api.telegram.org/bot$apiToken/sendMessage?" . http_build_query($data));
  header("Location: " . HOST_PATH);
  exit();
}

$get = $_GET["url"] ?? "";
$url = explode("/", is_string($get) ? trim($get, "/") : "");

const WA_NUMBER = "96181344798";

$waMessages = [
  "default"  => "السلام عليكم صلاح، أريد استشارة عن مشروعي",
  "ig"       => "السلام عليكم صلاح، رأيت حسابك على إنستغرام وأريد استشارة عن مشروعي",
  "linkedin" => "Hi Salah, I found you on LinkedIn and would like to discuss a project",
  "website"  => "السلام عليكم صلاح، رأيت موقعك وأريد استشارة عن مشروعي",
];

if ($url === ["wa"]) {
  $src = $_GET["utm_source"] ?? "default";
  $text = $waMessages[$src] ?? $waMessages["default"];
  header("Cache-Control: no-store");
  header("Location: https://wa.me/" . WA_NUMBER . "?text=" . rawurlencode($text), true, 302);
  exit();
}

// Older per-platform short links, kept so links already shared keep working
$shortLinks = [
  "ig" => "السلام عليكم استاذ صلاح، رأيت حسابك على إنستغرام وأريد استشارة عن مشروعي",
  "in" => "Hi Salah, I found you on LinkedIn and would like to discuss a project",
];

if (count($url) === 1 && isset($shortLinks[$url[0]])) {
  header("Cache-Control: no-store");
  header("Location: https://wa.me/" . WA_NUMBER . "?text=" . rawurlencode($shortLinks[$url[0]]), true, 302);
  exit();
}
$langs = ["en", "ar"]; // 1st language is the default

$pages = ["home", "about", "strength", "portfolio", "contact"]; // 1st page is the default

$_lang = isset($url[0]) && in_array($url[0], $langs) ? $url[0] : $langs[0];
$_page = isset($url[1]) && in_array($url[1], $pages) ? $url[1] : $pages[0];

$projects = require __DIR__ . '/includes/projects.php';
$slug = $url[2] ?? null;
$isProjectRoute = $_page === 'portfolio' && $slug !== null;
$isPreview = ($url[3] ?? null) === 'preview';
$project = $isProjectRoute && !isset($url[$isPreview ? 4 : 3]) ? ($projects[$slug] ?? null) : null;
if ($isProjectRoute && !$project) {
  http_response_code(404);
}

if ($_lang == "ar") {

  include_once "langs/ar.php";
}

function __($txt) {

  global $TRANSLATE;

  if (isset($TRANSLATE) && isset($TRANSLATE[$txt])) {
    return $TRANSLATE[$txt];
  }
  return $txt;
}

function e(string $text): string
{
  return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

if ($project) {
  $projectPath = "/{$_lang}/portfolio/{$slug}";
  $otherLang = $_lang === 'ar' ? 'en' : 'ar';
  $alternatePath = "/{$otherLang}/portfolio/{$slug}" . ($isPreview ? '/preview' : '');
  $pageTitle = $project[$_lang]['title'] . ($isPreview ? ' | ' . __('Screenshot preview') : '');
  $pageDescription = $project[$_lang]['description'];
} elseif ($isProjectRoute) {
  $pageTitle = __('Project not found');
}

include "includes/head.php";
include "includes/header.php";

include $isProjectRoute ? 'includes/project-detail.php' : 'includes/content.php';
include "includes/close.php";
