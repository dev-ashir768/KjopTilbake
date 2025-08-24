<?php
// $base_url = 'http://' . $_SERVER['HTTP_HOST'];
$base_url = 'https://' . $_SERVER['HTTP_HOST'];
$tools_base_url = 'https://tools.xn--kjptilbake-1cb.com';
?>

<!-- Footer -->
<footer class="bg-gray-800 text-gray-300">
  <div class="container mx-auto px-6 pt-16">
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10">
      <!-- Logo and About -->
      <div class="lg:col-span-2">
        <a href="<?php echo $base_url; ?>">
          <img src="<?php echo $base_url; ?>/assets/images/logo.png" class="mb-4 rounded-md p-1.5 bg-white" width="100"
            alt="logo" />
        </a>
        <p class="max-w-md text-gray-400"> Norges ledende tjeneste for tilbakekjøp av verdifulle gjenstander. Få
          kontanter i dag, kjøp tilbake når det passer deg. </p>
      </div>
      <!-- Links -->
      <div>
        <h4 class="text-lg font-semibold text-white mb-4">Meny</h4>
        <ul class="space-y-3 text-gray-400">
          <li>
            <a href="<?php echo $base_url; ?>/#how-it-works" class="hover:text-white transition-colors">Slik fungerer
              det</a>
          </li>
          <li>
            <a href="<?php echo $base_url; ?>/#faq" class="hover:text-white transition-colors">Ofte stilte spørsmål</a>
          </li>
          <li>
            <a href="<?php echo $base_url; ?>/#contact" class="hover:text-white transition-colors">Kontakt</a>
          </li>
          <li>
            <a href="<?php echo $tools_base_url; ?>" class="hover:text-white transition-colors">Logg inn</a>
          </li>
        </ul>
      </div>
      <!-- Legal -->
      <div>
        <h4 class="text-lg font-semibold text-white mb-4">Juridisk</h4>
        <ul class="space-y-3 text-gray-400">
          <li>
            <a href="<?php echo $base_url; ?>/terms-and-conditions" class="hover:text-white transition-colors">Vilkår og
              betingelser</a>
          </li>
          <li>
            <a href="<?php echo $base_url; ?>/privacy-policy"
              class="hover:text-white transition-colors">Personvernerklæring</a>
          </li>
        </ul>
      </div>
    </div>
    <div class="mt-12 border-t border-gray-700 py-8 text-center text-sm text-gray-400">
      <p>&copy; <span id="current-year"></span> KjøpTilbake AS. Alle rettigheter forbeholdt.</p>
    </div>
  </div>
</footer>
<!-- script -->
<script src="<?php echo $base_url; ?>/assets/js/script.js"></script>
</body>

</html>