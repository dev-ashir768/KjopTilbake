<?php
$base_url = 'http://' . $_SERVER['HTTP_HOST'];
$page_title = 'Personvernerklæring - KjøpTilbake';

define('ROOT_PATH', dirname(__DIR__, 2));

include ROOT_PATH . '/contents/includes/header.php';
?>

<main class="bg-gray-100">
  <!-- Hero Section -->
  <section class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-6 max-w-4xl">
      <h1 class="text-4xl md:text-5xl font-bold text-nordic-gray text-center mb-6">Personvernerklæring</h1>
      <p class="text-lg text-gray-600 text-center mb-12">Sist oppdatert: 25.08.2025</p>
      <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-200/60">
        <p class="text-gray-600 leading-relaxed mb-8">
          Hos KjøpTilbake tar vi ditt personvern på alvor. Denne erklæringen forklarer hvordan vi samler inn, bruker og
          beskytter dine personopplysninger.
        </p>

        <!-- Section 1 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">1. Hvilken informasjon samler vi inn?</h2>
          <ul class="list-disc list-inside space-y-2 text-gray-600">
            <li><span class="font-medium">Personopplysninger:</span> Navn, e-post, telefonnummer, adresse.</li>
            <li><span class="font-medium">Kontoinformasjon:</span> Brukernavn, passord.</li>
            <li><span class="font-medium">Transaksjonsdata:</span> Opplysninger om gjenstander du selger og kjøper
              tilbake.</li>
            <li><span class="font-medium">Tekniske data:</span> IP-adresse, nettlesertype, enhetsinformasjon.</li>
          </ul>
        </div>

        <!-- Section 2 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">2. Hvordan bruker vi informasjonen?</h2>
          <ul class="list-disc list-inside space-y-2 text-gray-600">
            <li>For å tilby og forbedre våre tjenester.</li>
            <li>For å opprette og administrere din brukerkonto.</li>
            <li>For å kommunisere med deg om avtaler, oppdateringer og kundeservice.</li>
            <li>For å overholde lovpålagte krav.</li>
          </ul>
        </div>

        <!-- Section 3 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">3. Deling av data</h2>
          <p class="text-gray-600 leading-relaxed">
            Vi deler ikke dine personopplysninger med tredjeparter, med unntak av:
          </p>
          <ul class="list-disc list-inside space-y-2 text-gray-600 mt-2">
            <li>Betalingsleverandører for å håndtere betalinger.</li>
            <li>Myndigheter dersom vi er lovpålagt.</li>
          </ul>
        </div>

        <!-- Section 4 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">4. Lagring av data</h2>
          <ul class="list-disc list-inside space-y-2 text-gray-600">
            <li>Vi lagrer dine opplysninger så lenge du har en aktiv konto hos oss eller så lenge det kreves av loven.
            </li>
            <li>Du kan be om sletting av data ved å kontakte oss.</li>
          </ul>
        </div>

        <!-- Section 5 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">5. Dine rettigheter</h2>
          <ul class="list-disc list-inside space-y-2 text-gray-600">
            <li>Rett til innsyn, retting og sletting av dine personopplysninger.</li>
            <li>Rett til å klage til Datatilsynet.</li>
          </ul>
        </div>

        <!-- Section 6 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">6. Informasjonskapsler (Cookies)</h2>
          <p class="text-gray-600 leading-relaxed">
            Vi bruker cookies for å forbedre brukeropplevelsen og samle statistikk. Du kan administrere cookies i
            nettleserens innstillinger.
          </p>
        </div>

        <!-- Section 7 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">7. Sikkerhet</h2>
          <p class="text-gray-600 leading-relaxed">
            Vi bruker moderne sikkerhetstiltak for å beskytte dine data mot uautorisert tilgang.
          </p>
        </div>

        <!-- Section 8 -->
        <div class="mb-8">
          <h2 class="text-2xl font-semibold text-gray-800 mb-4">8. Kontakt oss</h2>
          <p class="text-gray-600 leading-relaxed">
            For spørsmål om personvern, kontakt oss på:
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