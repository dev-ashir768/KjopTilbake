<?php
// $base_url = 'http://' . $_SERVER['HTTP_HOST'];
$base_url = 'https://' . $_SERVER['HTTP_HOST'];
define('ROOT_PATH', dirname(__DIR__, 2));
include ROOT_PATH . '/contents/includes/header.php';
?>

<main>
  <!-- Hero Section -->
  <section id="evaluate-an-item" class="py-24 md:py-32 text-center hero-gradient relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10">
      <div
        class="inline-flex items-center px-4 py-2 bg-white/60 backdrop-blur-sm rounded-full mb-6 shadow-sm border border-gray-200/50">
        <span class="text-[#004097] text-sm font-semibold">Norges mest pålitelige tilbakekjøpstjeneste</span>
      </div>
      <h1 class="text-4xl md:text-6xl font-extrabold text-nordic-gray leading-tight"> Selg nå. Kjøp tilbake senere.
      </h1>
      <p class="text-xl md:text-2xl mt-4 max-w-3xl mx-auto font-semibold">
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-700">Enkelt og trygt.</span>
      </p>
      <p class="text-lg md:text-xl text-gray-500 mt-8 max-w-3xl mx-auto"> Få umiddelbar utbetaling for verdifulle
        gjenstander og full fleksibilitet til å kjøpe dem tilbake når det passer deg best. </p>
      <!-- Sale Item Form -->
      <div class="mt-12 max-w-2xl mx-auto bg-white p-6 rounded-2xl shadow-xl border border-gray-200/60">
        <label for="item-description" class="block text-xl font-semibold text-gray-800 mb-5">Hva ønsker du å selge for
          tilbakekjøp?</label>
        <div class="flex flex-col gap-4">
          <input id="item-description" type="text"
            class="w-full px-5 py-4 text-base sm:text-lg rounded-xl border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#004097] focus:border-[#004097] shadow-inner"
            placeholder="F.eks. Rolex Submariner, iPhone 15 Pro..." />
          <button
            class="w-full sm:w-auto bg-[#004097] hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-semibold text-lg btn-animate whitespace-nowrap">
            Få gratis verdivurdering </button>
        </div>
        <div
          class="flex flex-col sm:flex-row items-center justify-center space-y-3 sm:space-y-0 sm:space-x-6 mt-6 pt-4 border-t border-gray-200">
          <div class="flex items-center text-sm text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2 text-nordic-green" viewBox="0 0 20 20"
              fill="currentColor">
              <path fill-rule="evenodd"
                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.414-1.414L11 10.586V6z"
                clip-rule="evenodd" />
            </svg> Svar innen 24 timer
          </div>
          <div class="flex items-center text-sm text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2 text-nordic-orange" viewBox="0 0 20 20"
              fill="currentColor">
              <path
                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
            </svg> 100% trygg tjeneste
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Category Icons Section -->
  <section class="py-20 bg-white">
    <div class="container mx-auto px-6 text-center">
      <h2 class="text-3xl md:text-4xl font-bold text-nordic-gray mb-12"> Vi aksepterer en rekke verdigjenstander </h2>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 max-w-6xl mx-auto">
        <!-- Klokker -->
        <div class="category-card bg-blue-100/40 rounded-2xl p-6 group">
          <div
            class="icon-bg relative bg-gradient-to-br from-blue-400 to-blue-500 rounded-xl p-4 mb-4 w-20 h-20 mx-auto flex items-center justify-center shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg"
              class="h-10 w-10 text-white transform transition-transform duration-300 group-hover:scale-110" fill="none"
              viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="7" />
              <polyline points="12 9 12 12 13.5 13.5" />
              <path d="M12 2a10 10 0 100 20 10 10 0 000-20z" />
            </svg>
          </div>
          <p class="font-bold text-lg text-gray-700 group-hover:text-[#004097] transition-colors"> Klokker </p>
        </div>
        <!-- Mobiler -->
        <div class="category-card bg-green-100/40 rounded-2xl p-6 group">
          <div
            class="icon-bg relative bg-gradient-to-br from-green-400 to-green-500 rounded-xl p-4 mb-4 w-20 h-20 mx-auto flex items-center justify-center shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg"
              class="h-10 w-10 text-white transform transition-transform duration-300 group-hover:scale-110" fill="none"
              viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
              <line x1="12" y1="18" x2="12.01" y2="18"></line>
            </svg>
          </div>
          <p class="font-bold text-lg text-gray-700 group-hover:text-green-600 transition-colors"> Mobiler </p>
        </div>
        <!-- Kjøretøy -->
        <div class="category-card bg-orange-100/40 rounded-2xl p-6 group">
          <div
            class="icon-bg relative bg-gradient-to-br from-orange-400 to-orange-500 rounded-xl p-4 mb-4 w-20 h-20 mx-auto flex items-center justify-center shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg"
              class="h-10 w-10 text-white transform transition-transform duration-300 group-hover:scale-110" fill="none"
              viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path
                d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2">
              </path>
              <circle cx="7" cy="17" r="2"></circle>
              <path d="M9 17h6"></path>
              <circle cx="17" cy="17" r="2"></circle>
            </svg>
          </div>
          <p class="font-bold text-lg text-gray-700 group-hover:text-orange-600 transition-colors"> Kjøretøy </p>
        </div>
        <!-- Smykker -->
        <div class="category-card bg-purple-100/40 rounded-2xl p-6 group">
          <div
            class="icon-bg relative bg-gradient-to-br from-purple-400 to-purple-500 rounded-xl p-4 mb-4 w-20 h-20 mx-auto flex items-center justify-center shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg"
              class="h-10 w-10 text-white transform transition-transform duration-300 group-hover:scale-110" fill="none"
              viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path d="M6 3h12l4 6-10 13L2 9Z"></path>
              <path d="M11 3 8 9l4 13 4-13-3-6"></path>
              <path d="M2 9h20"></path>
            </svg>
          </div>
          <p class="font-bold text-lg text-gray-700 group-hover:text-purple-600 transition-colors"> Smykker </p>
        </div>
        <!-- Luksus -->
        <div class="category-card bg-yellow-100/40 rounded-2xl p-6 group">
          <div
            class="icon-bg relative bg-gradient-to-br from-amber-400 to-amber-500 rounded-xl p-4 mb-4 w-20 h-20 mx-auto flex items-center justify-center shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg"
              class="h-10 w-10 text-white transform transition-transform duration-300 group-hover:scale-110" fill="none"
              viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <polygon
                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
              </polygon>
            </svg>
          </div>
          <p class="font-bold text-lg text-gray-700 group-hover:text-amber-600 transition-colors"> Luksus </p>
        </div>
      </div>
    </div>
  </section>
  <!-- How It Works Section -->
  <section id="how-it-works" class="py-20 bg-gray-50">
    <div class="container mx-auto px-6">
      <div class="text-center mb-16">
        <div class="inline-flex items-center px-4 py-2 bg-blue-100/70 rounded-full mb-4">
          <span class="text-[#004097] text-sm font-semibold">Enkel prosess</span>
        </div>
        <h2 class="text-4xl md:text-5xl font-bold text-nordic-gray mb-4"> Slik fungerer KjøpTilbake </h2>
        <p class="text-lg text-gray-600 max-w-3xl mx-auto"> En trygg og transparent prosess som gir deg umiddelbar
          utbetaling og fleksibilitet til å kjøpe tilbake. </p>
      </div>
      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Step 1 -->
        <div
          class="relative bg-white p-8 rounded-2xl shadow-lg border border-gray-100 text-center transform transition-transform hover:-translate-y-2 duration-300">
          <div
            class="bg-gradient-to-br from-blue-400 to-blue-600 w-20 h-20 flex items-center justify-center mx-auto rounded-2xl shadow-md mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24"
              stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
          </div>
          <div
            class="absolute top-4 right-4 bg-[#004097] text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold shadow">
            1 </div>
          <h3 class="text-xl font-semibold mb-2 text-gray-800"> Fyll ut skjemaet </h3>
          <p class="text-gray-600 mb-4"> Start med å fylle ut et enkelt og uforpliktende skjema om gjenstanden du ønsker
            å selge. </p>
          <div class="flex gap-2 justify-center items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="#004097" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5"
              data-replit-metadata="client/src/components/HowItWorks.tsx:73:18" data-component-name="CheckCircle">
              <path d="M21.801 10A10 10 0 1 1 17 3.335"></path>
              <path d="m9 11 3 3L22 4"></path>
            </svg>
            <p class="text-[#004097]">Gratis og enkelt</p>
          </div>
        </div>
        <!-- Step 2 -->
        <div
          class="relative bg-white p-8 rounded-2xl shadow-lg border border-gray-100 text-center transform transition-transform hover:-translate-y-2 duration-300">
          <div
            class="bg-gradient-to-br from-green-400 to-green-600 w-20 h-20 flex items-center justify-center mx-auto rounded-2xl shadow-md mb-6">
            <svg fill="#fff" width="800px" height="800px" class="h-10 w-10 text-white" viewBox="0 0 1024 1024"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M541.7 768v-45.3c46.3-2.4 81.5-15 108.7-37.8 27.2-22.8 40.8-53.1 40.8-88.2 0-37.8-11-65.7-35.3-83.4-24.6-20.1-59.8-35.4-111.6-45.3h-2.6V351.8c35.3 5.1 65.3 15 95.1 35.4l43.6-55.5c-43.6-27.9-89.9-42.9-138.8-45.3V256h-40.8v30.3c-40.8 2.4-76.3 15-103.5 37.8-27.2 22.8-40.8 53.1-40.8 88.2s11 63 35.3 80.7c21.7 17.7 59.8 32.7 108.7 42.9v118.5c-38.2-5.1-76.3-22.8-114.2-53.1l-48.9 53.1c48.9 40.5 103.5 63 163.3 68.1V768h41zm2.6-219.6c27.2 7.5 43.6 15 54.4 22.8 8.1 10.2 13.6 20.1 13.6 35.4s-5.5 25.2-19.1 35.4c-13.6 10.2-30.1 15-48.9 17.7V548.4zM449.2 440c-8.1-7.5-13.6-20.1-13.6-32.7 0-15 5.5-25.2 16.2-35.4 13.6-10.2 27.2-15 48.9-17.7v108.6c-27.2-7.8-43.4-15.3-51.5-22.8z" />
            </svg>
          </div>
          <div
            class="absolute top-4 right-4 bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold shadow">
            2 </div>
          <h3 class="text-xl font-semibold mb-2 text-gray-800"> Motta tilbud </h3>
          <p class="text-gray-600 mb-4"> Vi vurderer din gjenstand og sender deg et konkurransedyktig tilbud innen kort
            tid. </p>
          <div class="flex gap-2 justify-center items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="#004097" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="size-5 stroke-green-600" data-replit-metadata="client/src/components/HowItWorks.tsx:73:18"
              data-component-name="CheckCircle">
              <path d="M21.801 10A10 10 0 1 1 17 3.335"></path>
              <path d="m9 11 3 3L22 4"></path>
            </svg>
            <p class="text-green-600">Innen 24 timer</p>
          </div>
        </div>
        <!-- Step 3 -->
        <div
          class="relative bg-white p-8 rounded-2xl shadow-lg border border-gray-100 text-center transform transition-transform hover:-translate-y-2 duration-300">
          <div
            class="bg-gradient-to-br from-orange-400 to-orange-600 w-20 h-20 flex items-center justify-center mx-auto rounded-2xl shadow-md mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24"
              stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.5L15.232 5.232z" />
            </svg>
          </div>
          <div
            class="absolute top-4 right-4 bg-orange-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold shadow">
            3 </div>
          <h3 class="text-xl font-semibold mb-2 text-gray-800"> Signer og få Utbetaling </h3>
          <p class="text-gray-600 mb-4"> Godta tilbudet og signer avtalen trygt og enkelt digitalt med BankID. </p>
          <div class="flex gap-2 justify-center items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="current" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="size-5 stroke-orange-600" data-replit-metadata="client/src/components/HowItWorks.tsx:73:18"
              data-component-name="CheckCircle">
              <path d="M21.801 10A10 10 0 1 1 17 3.335"></path>
              <path d="m9 11 3 3L22 4"></path>
            </svg>
            <p class="text-orange-600">Samme dag</p>
          </div>
        </div>
        <!-- Step 4 -->
        <div
          class="relative bg-white p-8 rounded-2xl shadow-lg border border-gray-100 text-center transform transition-transform hover:-translate-y-2 duration-300">
          <div
            class="bg-gradient-to-br from-gray-600 to-gray-800 w-20 h-20 flex items-center justify-center mx-auto rounded-2xl shadow-md mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24"
              stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
          </div>
          <div
            class="absolute top-4 right-4 bg-gray-700 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold shadow">
            4 </div>
          <h3 class="text-xl font-semibold mb-2 text-gray-800"> Kjøp tilbake </h3>
          <p class="text-gray-600 mb-4"> Du har full kontroll med opptil 90 dager til å kjøpe gjenstanden tilbake til
            forhåndsbestemt pris. </p>
          <div class="flex gap-2 justify-center items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="current" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="size-5 stroke-gray-700" data-replit-metadata="client/src/components/HowItWorks.tsx:73:18"
              data-component-name="CheckCircle">
              <path d="M21.801 10A10 10 0 1 1 17 3.335"></path>
              <path d="m9 11 3 3L22 4"></path>
            </svg>
            <p class="text-gray-700">90 dagers garanti</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Timeline Section -->
  <section id="timeline" class="py-20 bg-white">
    <div class="container mx-auto px-6">
      <div
        class="max-w-5xl mx-auto bg-gradient-to-br from-blue-50 to-indigo-100/70 p-8 md:p-12 rounded-3xl shadow-xl border border-gray-200/80">
        <div class="text-center mb-12">
          <h2 class="text-4xl font-bold text-gray-800"> Tidslinje for prosessen </h2>
          <p class="text-lg text-gray-600 mt-2"> Fra innsending til utbetaling på rekordtid </p>
        </div>
        <div class="relative">
          <!-- Progress Line -->
          <div class="absolute top-8 left-0 w-full h-1 bg-gray-200">
            <div class="h-full bg-gradient-to-r from-blue-400 via-green-400 to-orange-400" style="width: 66.66%"></div>
          </div>
          <!-- Timeline Steps for larger screens -->
          <div class="hidden md:flex justify-between items-start">
            <!-- Step 1: Dag 0 -->
            <div class="timeline-card text-center w-1/4">
              <div
                class="mx-auto w-16 h-16 flex items-center justify-center bg-white border-4 border-blue-400 rounded-full shadow-lg z-10 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#004097]" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
              </div>
              <p class="mt-4 font-bold text-gray-800">Dag 0</p>
              <p class="text-sm text-gray-600">Innsending</p>
            </div>
            <!-- Step 2: Dag 1 -->
            <div class="timeline-card text-center w-1/4">
              <div
                class="mx-auto w-16 h-16 flex items-center justify-center bg-white border-4 border-green-400 rounded-full shadow-lg z-10 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </div>
              <p class="mt-4 font-bold text-gray-800">Dag 1</p>
              <p class="text-sm text-gray-600">Vurdering</p>
            </div>
            <!-- Step 3: Dag 2 -->
            <div class="timeline-card text-center w-1/4">
              <div
                class="mx-auto w-16 h-16 flex items-center justify-center bg-white border-4 border-orange-400 rounded-full shadow-lg z-10 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-500" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
              </div>
              <p class="mt-4 font-bold text-gray-800">Dag 2</p>
              <p class="text-sm text-gray-600">Utbetaling</p>
            </div>
            <!-- Step 4: Dag 90 -->
            <div class="timeline-card text-center w-1/4">
              <div
                class="mx-auto w-16 h-16 flex items-center justify-center bg-white border-4 border-gray-300 rounded-full shadow-lg z-10 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-500" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5" />
                  <path d="M4 11a8 8 0 101.46-4.87" />
                  <path d="M20 13a8 8 0 10-1.46 4.87" />
                </svg>
              </div>
              <p class="mt-4 font-bold text-gray-800">Dag 90</p>
              <p class="text-sm text-gray-600">Siste dag</p>
            </div>
          </div>
          <!-- Timeline Steps for smaller screens -->
          <div class="md:hidden space-y-8">
            <!-- Step 1: Dag 0 -->
            <div class="timeline-card flex items-center">
              <div
                class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-white border-4 border-blue-400 rounded-full shadow-lg z-10 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#004097]" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
              </div>
              <div class="ml-6">
                <p class="font-bold text-gray-800">Dag 0</p>
                <p class="text-sm text-gray-600">Innsending</p>
              </div>
            </div>
            <!-- Step 2: Dag 1 -->
            <div class="timeline-card flex items-center">
              <div
                class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-white border-4 border-green-400 rounded-full shadow-lg z-10 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </div>
              <div class="ml-6">
                <p class="font-bold text-gray-800">Dag 1</p>
                <p class="text-sm text-gray-600">Vurdering</p>
              </div>
            </div>
            <!-- Step 3: Dag 2 -->
            <div class="timeline-card flex items-center">
              <div
                class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-white border-4 border-orange-400 rounded-full shadow-lg z-10 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-500" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
              </div>
              <div class="ml-6">
                <p class="font-bold text-gray-800">Dag 2</p>
                <p class="text-sm text-gray-600">Utbetaling</p>
              </div>
            </div>
            <!-- Step 4: Dag 90 -->
            <div class="timeline-card flex items-center">
              <div
                class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-white border-4 border-gray-300 rounded-full shadow-lg z-10 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-500" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5" />
                  <path d="M4 11a8 8 0 101.46-4.87" />
                  <path d="M20 13a8 8 0 10-1.46 4.87" />
                </svg>
              </div>
              <div class="ml-6">
                <p class="font-bold text-gray-800">Dag 90</p>
                <p class="text-sm text-gray-600">Siste dag</p>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center mt-8 text-sm text-gray-600 italic">
          <p> ⚡ Raskere enn tradisjonelle pantehus - moderne teknologi møter personlig service </p>
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 text-center mt-20 max-w-4xl mx-auto">
        <div>
          <div class="text-5xl font-bold text-[#004097] mb-2">24t</div>
          <p class="text-gray-600">Gjennomsnittlig responstid</p>
        </div>
        <div>
          <div class="text-5xl font-bold text-green-600 mb-2">98%</div>
          <p class="text-gray-600">Fornøyde kunder</p>
        </div>
        <div>
          <div class="text-5xl font-bold text-orange-600 mb-2">90d</div>
          <p class="text-gray-600">Tilbakekjøpsgaranti</p>
        </div>
      </div>
    </div>
  </section>
  <!-- FAQ Section -->
  <section id="faq" class="py-20 bg-white">
    <div class="container mx-auto px-6 max-w-4xl">
      <div class="text-center mb-12">
        <h2 class="text-4xl md:text-5xl font-bold text-nordic-gray"> Ofte stilte spørsmål </h2>
        <p class="text-lg text-gray-600 mt-4"> Alt du trenger å vite om vår tilbakekjøpstjeneste. </p>
      </div>
      <div class="space-y-4" id="faq-accordion">
        <!-- FAQ Item 1 -->
        <div class="faqs-animate bg-gray-50 rounded-xl overflow-hidden">
          <div class="faq-question cursor-pointer p-5 flex justify-between items-center transition-colors">
            <h3 class="font-semibold text-lg text-gray-800">Hvilken verdi får jeg på min gjenstand</h3>
            <svg xmlns="http://www.w3.org/2000/svg" class="faq-arrow h-6 w-6 text-[#004097] transition-transform"
              fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
          <div class="faq-answer hidden px-6 py-5 text-gray-600 leading-relaxed">
            <p>Vanligvis gir vi 70-80% av verdien gjenstanden blir solgt for i dagens market.</p>
          </div>
        </div>
        <!-- FAQ Item 2 -->
        <div class="faqs-animate bg-gray-50 rounded-xl overflow-hidden">
          <div class="faq-question cursor-pointer p-5 flex justify-between items-center transition-colors">
            <h3 class="font-semibold text-lg text-gray-800">Er dette et lån?</h3>
            <svg xmlns="http://www.w3.org/2000/svg" class="faq-arrow h-6 w-6 text-[#004097] transition-transform"
              fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
          <div class="faq-answer hidden px-6 py-5 text-gray-600 leading-relaxed">
            <p>Nei, dette er ikke et lån. Du selger gjenstanden til oss og får mulighet til å kjøpe den tilbake innen en
              avtalt periode. Det er ingen renter eller skjulte kostnader.</p>
          </div>
        </div>
        <!-- FAQ Item 3 -->
        <div class="faqs-animate bg-gray-50 rounded-xl overflow-hidden">
          <div class="faq-question cursor-pointer p-5 flex justify-between items-center transition-colors">
            <h3 class="font-semibold text-lg text-gray-800">Hva hvis jeg ikke kjøper tilbake?</h3>
            <svg xmlns="http://www.w3.org/2000/svg" class="faq-arrow h-6 w-6 text-[#004097] transition-transform"
              fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
          <div class="faq-answer hidden px-6 py-5 text-gray-600 leading-relaxed">
            <p>Da beholder vi gjenstanden og du beholder pengene du fikk ved salget. Det er ingen ytterligere
              forpliktelser fra din side.</p>
          </div>
        </div>
        <!-- FAQ Item 4 -->
        <div class="faqs-animate bg-gray-50 rounded-xl overflow-hidden">
          <div class="faq-question cursor-pointer p-5 flex justify-between items-center transition-colors">
            <h3 class="font-semibold text-lg text-gray-800">Hvor trygg er lagringen?</h3>
            <svg xmlns="http://www.w3.org/2000/svg" class="faq-arrow h-6 w-6 text-[#004097] transition-transform"
              fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
          <div class="faq-answer hidden px-6 py-5 text-gray-600 leading-relaxed">
            <p>Vi oppbevarer alle gjenstander i sikre, forsikrede lokaler med avanserte sikkerhetssystemer. Alle
              gjenstander er fullt forsikret mot tyveri og skade.</p>
          </div>
        </div>
        <!-- FAQ Item 5 -->
        <div class="faqs-animate bg-gray-50 rounded-xl overflow-hidden">
          <div class="faq-question cursor-pointer p-5 flex justify-between items-center transition-colors">
            <h3 class="font-semibold text-lg text-gray-800">Hvor raskt får jeg pengene?</h3>
            <svg xmlns="http://www.w3.org/2000/svg" class="faq-arrow h-6 w-6 text-[#004097] transition-transform"
              fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
          <div class="faq-answer hidden px-6 py-5 text-gray-600 leading-relaxed">
            <p>Når du aksepterer vårt tilbud, blir pengene overført til din bankkonto samme dag eller neste virkedag.
            </p>
          </div>
        </div>
        <!-- FAQ Item 6 -->
        <div class="faqs-animate bg-gray-50 rounded-xl overflow-hidden">
          <div class="faq-question cursor-pointer p-5 flex justify-between items-center transition-colors">
            <h3 class="font-semibold text-lg text-gray-800">Kan jeg forlenge tilbakekjøpsperioden?</h3>
            <svg xmlns="http://www.w3.org/2000/svg" class="faq-arrow h-6 w-6 text-[#004097] transition-transform"
              fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
          <div class="faq-answer hidden px-6 py-5 text-gray-600 leading-relaxed">
            <p>Ja, du kan forlenge perioden mot en mindre gebyr. Kontakt oss før fristen går ut for å diskutere
              muligheter.</p>
          </div>
        </div>
        <!-- FAQ Item 7 -->
        <div class="faqs-animate bg-gray-50 rounded-xl overflow-hidden">
          <div class="faq-question cursor-pointer p-5 flex justify-between items-center transition-colors">
            <h3 class="font-semibold text-lg text-gray-800">Hvilke gjenstander aksepterer dere?</h3>
            <svg xmlns="http://www.w3.org/2000/svg" class="faq-arrow h-6 w-6 text-[#004097] transition-transform"
              fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
          <div class="faq-answer hidden px-6 py-5 text-gray-600 leading-relaxed">
            <p>Vi aksepterer klokker, smykker, mobiltelefoner, kameraer og andre verdifulle gjenstander som har god
              videresalgsverdi. Kontakt oss hvis du er usikker på om din gjenstand kvalifiserer.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Contact Section -->
  <section id="contact" class="py-20 bg-gray-100">
    <div class="container mx-auto px-6">
      <div class="text-center mb-16">
        <h2 class="text-4xl md:text-5xl font-bold text-gray-800"> Kontakt oss </h2>
        <p class="text-lg text-gray-600 mt-4"> Har du spørsmål om tilbakekjøpstjenesten? Vi er her for deg </p>
      </div>
      <div class="max-w-7xl mx-auto grid lg:grid-cols-3 gap-8">
        <!-- Contact Form -->
        <div class="lg:col-span-2 bg-white p-8 rounded-2xl shadow-lg">
          <h3 class="text-2xl font-semibold mb-6 text-gray-800"> Send oss en melding </h3>
          <form action="#" method="POST" class="space-y-6">
            <div class="grid sm:grid-cols-2 gap-6">
              <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Navn</label>
                <input type="text" name="name" id="name" placeholder="Skriv inn navn"
                  class="block w-full px-4 py-3 rounded-lg border-2 bg-gray-50 border-gray-200 focus:bg-white focus:border-[#004097] focus:ring-[#004097]" />
              </div>
              <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-post</label>
                <input type="email" name="email" id="email" placeholder="Skriv inn e-post"
                  class="block w-full px-4 py-3 rounded-lg border-2 bg-gray-50 border-gray-200 focus:bg-white focus:border-[#004097] focus:ring-[#004097]" />
              </div>
            </div>
            <div>
              <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Emne</label>
              <input type="text" name="subject" id="subject" placeholder="Skriv inn emne"
                class="block w-full px-4 py-3 rounded-lg border-2 bg-gray-50 border-gray-200 focus:bg-white focus:border-[#004097] focus:ring-[#004097]" />
            </div>
            <div>
              <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Melding</label>
              <textarea id="message" name="message" rows="5" placeholder="Skriv inn Melding"
                class="block w-full px-4 py-3 rounded-lg border-2 bg-gray-50 border-gray-200 focus:bg-white focus:border-[#004097] focus:ring-[#004097] resize-none"></textarea>
            </div>
            <div>
              <button type="submit"
                class="w-full bg-[#004097] text-white px-6 py-4 rounded-lg font-semibold hover:bg-blue-700 btn-animate text-lg">
                Send melding </button>
            </div>
          </form>
        </div>
        <!-- Right Side Cards -->
        <div class="space-y-8">
          <!-- Contact Info Card -->
          <div class="bg-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-xl font-semibold mb-4 text-gray-800"> Kontaktinformasjon </h3>
            <div class="space-y-4">
              <div class="flex items-center text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-[#004097]" fill="none"
                  viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span>+47 41 75 38 84</span>
              </div>
              <div class="flex items-center text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-[#004097]" fill="none"
                  viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span>asdullah99@hotmail.com</span>
              </div>
              <div class="flex items-center text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-[#004097]" fill="none"
                  viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                <span>Tilgjengelig 09-17</span>
              </div>
            </div>
          </div>
          <!-- Opening Hours Card -->
          <div class="bg-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-xl font-semibold mb-4 text-gray-800"> Åpningstider </h3>
            <div class="space-y-2 text-gray-600">
              <div class="flex justify-between">
                <span>Mandag - Fredag</span>
                <span class="font-medium text-gray-800">09:00 - 00:00</span>
              </div>
              <div class="flex justify-between">
                <span>Lørdag</span>
                <span class="font-medium text-gray-800">10:00 - 22:00</span>
              </div>
              <div class="flex justify-between">
                <span>Søndag</span>
                <span class="font-medium text-gray-800">12:00 - 20:00</span>
              </div>
            </div>
          </div>
          <!-- Social Media Card -->
          <div class="bg-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-xl font-semibold mb-4 text-gray-800"> Følg oss </h3>
            <div class="flex space-x-4">
              <a href="https://fb.me/g/3u8qmOab3/ZVqhqqiZ" target="blank" class="text-gray-500 hover:text-[#004097]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor">
                  <path
                    d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z" />
                </svg>
              </a>
              <!--<a href="#" target="blank" class="text-gray-500 hover:text-[#004097]">-->
              <!--  <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor">-->
              <!--    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.85s-.011 3.585-.069 4.85c-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07s-3.585-.012-4.85-.07c-3.252-.148-4.771-1.691-4.919-4.919-.058-1.265-.069-1.645-.069-4.85s.011-3.585.069-4.85c.149-3.225 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.85-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948s.014 3.667.072 4.947c.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072s3.667-.014 4.947-.072c4.358-.2 6.78-2.618 6.98-6.98.059-1.281.073-1.689.073-4.948s-.014-3.667-.072-4.947c-.2-4.358-2.618-6.78-6.98-6.98-1.281-.059-1.689-.073-4.948-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.162 6.162 6.162 6.162-2.759 6.162-6.162-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4s1.791-4 4-4 4 1.79 4 4-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.441 1.441 1.441 1.441-.645 1.441-1.441-.645-1.44-1.441-1.44z" />-->
              <!--  </svg>-->
              <!--</a>-->
              <!--<a href="#" target="blank" class="text-gray-500 hover:text-[#004097]">-->
              <!--  <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor">-->
              <!--    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />-->
              <!--  </svg>-->
              <!--</a>-->
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php
include ROOT_PATH . '/contents/includes/footer.php';
?>