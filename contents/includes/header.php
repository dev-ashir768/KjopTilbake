<?php
// $base_url = 'http://' . $_SERVER['HTTP_HOST'];
$base_url = 'https://' . $_SERVER['HTTP_HOST'];
$tools_base_url = 'https://tools.xn--kjptilbake-1cb.com';
?>

<!DOCTYPE html>
<html lang="no">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'KjøpTilbake'; ?></title>
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="<?php echo $base_url; ?>/assets/images/favicon.png">
  <!-- Tailwind CSS -->
  <script src="<?php echo $base_url; ?>/assets/css/tailwind-3.4.17.css"></script>
  <!-- Custom CSS -->
  <link href="<?php echo $base_url; ?>/assets/css/style.css" rel="stylesheet" />
  <!-- jQuery -->
  <script src="<?php echo $base_url; ?>/assets/js/jquery.min.js"></script>
  <!-- sweetalert -->
  <script src="<?php echo $base_url; ?>/assets/js/sweetalert2@11.js"></script>
  <!-- Custom Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="<?php echo $base_url; ?>/assets/fonts/inter.css" rel="stylesheet" />
</head>

<body class="text-nordic-gray">
  <!-- Header -->
  <header class="bg-white sticky top-0 z-50 border-b border-gray-200">
    <nav class="container mx-auto px-6 flex justify-between items-center h-20">
      <!-- Desktop Navigation Links -->
      <div
        class="w-full hidden md:grid grid-cols-8 place-items-center w-full gap-x-4 text-base font-medium text-gray-600">
        <div class="col-span-3 flex justify-center gap-x-8 w-full">
          <a href="#evaluate-an-item" class="hover:text-[#004097] transition-colors"
            data-section="#evaluate-an-item">Vurder en gjenstand</a>
          <a href="<?php echo $base_url; ?>/#how-it-works" class="hover:text-[#004097] transition-colors"
            data-section="#how-it-works">Hvordan det fungerer</a>
          <a href="<?php echo $base_url; ?>/#faq" class="hover:text-[#004097] transition-colors"
            data-section="#faq">Ofte stilte spørsmål</a>
        </div>
        <!-- Logo -->
        <div class="col-span-2 mx-auto">
          <a href="<?php echo $base_url; ?>">
            <img src="<?php echo $base_url; ?>/assets/images/logo.png" width="100" alt="logo" />
          </a>
        </div>
        <div class="col-span-3 flex justify-center gap-x-8 w-full">
          <a href="<?php echo $tools_base_url ?>/login" target="blank"
            class="hover:text-[#004097] transition-colors">Logg in</a>
          <a href="<?php echo $tools_base_url ?>/register" target="blank"
            class="hover:text-[#004097] transition-colors">Bli Kunde</a>
          <a href="<?php echo $base_url; ?>/#contact" class="hover:text-[#004097] transition-colors"
            data-section="#contact">Kontakt oss</a>
        </div>
      </div>
      <div class="md:hidden">
        <a href="<?php echo $base_url; ?>">
          <img src="<?php echo $base_url; ?>/assets/images/logo.png" width="100" alt="logo" />
        </a>
      </div>
      <!-- Mobile Menu Button -->
      <div class="md:hidden">
        <button id="mobile-menu-button" class="text-gray-600 hover:text-[#004097]">
          <svg id="menu-open-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
          </svg>
          <svg id="menu-close-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 hidden" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </nav>
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
      <a href="#evaluate-an-item"
        class="block py-3 px-6 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-[#004097]"
        data-section="#evaluate-an-item">Vurder en gjenstand</a>
      <a href="<?php echo $base_url; ?>/#how-it-works"
        class="block py-3 px-6 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-[#004097]"
        data-section="#how-it-works">Hvordan det fungerer</a>
      <a href="<?php echo $base_url; ?>/#faq"
        class="block py-3 px-6 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-[#004097]"
        data-section="#faq">Ofte stilte spørsmål</a>
      <a href="https://tools.xn--kjptilbake-1cb.com/login" target="blank"
        class="block py-3 px-6 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-[#004097]">Logg in</a>
      <a href="https://tools.xn--kjptilbake-1cb.com/register" target="blank"
        class="block py-3 px-6 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-[#004097]">Bli Kunde</a>
      <a href="<?php echo $base_url; ?>/#contact"
        class="block py-3 px-6 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-[#004097]"
        data-section="#contact">Kontakt oss</a>
    </div>
  </header>