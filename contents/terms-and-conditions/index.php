<?php
// $base_url = 'http://' . $_SERVER['HTTP_HOST'];
$base_url = 'https://' . $_SERVER['HTTP_HOST'];
$page_title = 'Vilkår og betingelser - KjøpTilbake';

define('ROOT_PATH', dirname(__DIR__, 2));

include ROOT_PATH . '/contents/includes/header.php';
?>

<main class="bg-gray-100">
  <!-- Hero Section -->
  <section class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-6 max-w-4xl">
      <h1 class="text-4xl md:text-5xl font-bold text-nordic-gray text-center mb-6">Vilkår og betingelser</h1>
      <p class="text-lg text-gray-600 text-center mb-12">Sist oppdatert: 25.08.2025</p>
      <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-200/60">
        <p class="text-gray-600 leading-relaxed mb-8">
          Velkommen til KjøpTilbake. Ved å bruke vår nettside og våre tjenester, godtar du følgende vilkår og
          betingelser. Les disse nøye før du registrerer deg eller benytter deg av våre tjenester.
        </p>

        <!-- Section 1 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">1. Generell informasjon</h2>
          <p class="text-gray-600 leading-relaxed">
            KjøpTilbake AS tilbyr en løsning hvor du kan selge eiendeler til oss og ha en mulighet til å kjøpe dem
            tilbake innen en avtalt periode. Ved å bruke våre tjenester bekrefter du at du er over 18 år og juridisk i
            stand til å inngå bindende avtaler.
          </p>
        </div>

        <!-- Section 2 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">2. Tjenestens natur</h2>
          <ul class="list-disc list-inside space-y-2 text-gray-600">
            <li>Når du selger en gjenstand til oss, overføres eiendomsretten til KjøpTilbake AS.</li>
            <li>Du har mulighet til å kjøpe tilbake gjenstanden innenfor den perioden som er spesifisert i kontrakten.
            </li>
            <li>Dersom tilbakekjøp ikke skjer innen fristen, forblir gjenstanden KjøpTilbake sin eiendom.</li>
          </ul>
        </div>

        <!-- Section 3 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">3. Registrering og brukerkonto</h2>
          <ul class="list-disc list-inside space-y-2 text-gray-600">
            <li>Du må opprette en konto for å bruke våre tjenester.</li>
            <li>Du er ansvarlig for å oppgi korrekt informasjon og holde den oppdatert.</li>
            <li>Du er ansvarlig for å oppbevare passord sikkert og ikke dele det med andre.</li>
          </ul>
        </div>

        <!-- Section 4 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">4. Betalinger</h2>
          <ul class="list-disc list-inside space-y-2 text-gray-600">
            <li>Alle betalinger gjøres via sikre betalingsløsninger.</li>
            <li>KjøpTilbake tar ikke ansvar for forsinkelser eller feil som oppstår hos tredjeparts
              betalingsleverandører.</li>
          </ul>
        </div>

        <!-- Section 5 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">5. Ansvarsbegrensning</h2>
          <ul class="list-disc list-inside space-y-2 text-gray-600">
            <li>KjøpTilbake er ikke ansvarlig for indirekte tap, tap av fortjeneste eller andre økonomiske konsekvenser.
            </li>
            <li>Tjenesten tilbys "som den er" uten garantier utover det som er lovpålagt.</li>
          </ul>
        </div>

        <!-- Section 6 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">6. Endringer i vilkår</h2>
          <p class="text-gray-600 leading-relaxed">
            Vi forbeholder oss retten til å endre vilkårene. Endringer vil bli publisert på denne siden, og datoen
            oppdateres.
          </p>
        </div>

        <!-- Section 7 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">7. Kontaktinformasjon</h2>
          <p class="text-gray-600 leading-relaxed">
            For spørsmål om vilkår og betingelser, kontakt oss på:
          </p>
          <ul class="list-disc list-inside space-y-2 text-gray-600 mt-2">
            <li><span class="font-medium">E-post:</span> <a href="mailto:asdullah99@hotmail.com"
                class="text-[#004097] hover:underline">asdullah99@hotmail.com</a></li>
            <li><span class="font-medium">Telefon:</span> <a href="tel:+4741753884"
                class="text-[#004097] hover:underline">+47 41753884</a></li>
          </ul>
        </div>
      </div>
    </div>
  </section>
</main>

<?php
include ROOT_PATH . '/contents/includes/footer.php';
?>