
$(document).ready(function () {
  // FAQ Accordion
  $("#faq-accordion .faq-question").on("click", function () {
    const answer = $(this).siblings(".faq-answer");
    $("#faq-accordion .faq-answer").not(answer).slideUp(300);
    $("#faq-accordion .faq-question").not(this).removeClass("active");
    answer.slideToggle(300);
    $(this).toggleClass("active");
  });

  // Mobile menu toggle
  $("#mobile-menu-button").on("click", function () {
    $("#mobile-menu").slideToggle(300);
    $("#menu-open-icon").toggleClass("hidden");
    $("#menu-close-icon").toggleClass("hidden");
  });

  // Set the current year dynamically
  const currentYear = new Date().getFullYear();
  $("#current-year").text(currentYear);

  // Highlight active nav link based on scroll position
  $(window).on("scroll", function () {
    const scrollPos = $(window).scrollTop() + 100; // Offset for header height
    let activeSection = null;

    // Loop through sections with IDs
    $("section[id]").each(function () {
      const section = $(this);
      const sectionTop = section.offset().top;
      const sectionHeight = section.outerHeight();

      // Check if the current section is in the viewport
      if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
        activeSection = section.attr("id");
      }
    });

    // Remove active class from all nav links
    $("nav a[data-section], #mobile-menu a[data-section]").removeClass("active");

    // Add active class to the nav link corresponding to the active section
    if (activeSection) {
      $(`nav a[data-section="#${activeSection}"], #mobile-menu a[data-section="#${activeSection}"]`).addClass("active");
    }
  });

  // Trigger scroll event on page load to set initial active link
  $(window).trigger("scroll");

  // Smooth scrolling for nav links
  $('a[data-section]').on('click', function (e) {
    e.preventDefault();
    const target = $(this).attr('data-section');
    $('html, body').animate({
      scrollTop: $(target).offset().top
    }, 800);
  });
  
  // Contact form validation + send
  $("#contact form").on("submit", function (e) {
    e.preventDefault();

    const name = $("#name").val().trim();
    const email = $("#email").val().trim();
    const subject = $("#subject").val().trim();
    const message = $("#message").val().trim();

    if (!name || !email || !subject || !message) {
      Swal.fire("Oops!", "Vennligst fyll ut alle felt.", "error");
      return;
    }

    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
      Swal.fire("Feil", "Skriv inn en gyldig e-postadresse.", "warning");
      return;
    }

    $.ajax({
      url: "/send-email.php",
      type: "POST",
      data: { name, email, subject, message },
      success: function (response) {
        Swal.fire("Takk!", "Meldingen din er sendt!", "success");
        $("#contact form")[0].reset();
      },
      error: function () {
        Swal.fire("Oops!", "Noe gikk galt, prøv igjen senere.", "error");
      },
    });
  });
});