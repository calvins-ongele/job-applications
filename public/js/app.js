var MyScroll = "";
(function (window, document, $, undefined) {
  "use strict";
  var isMobile =
    /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Nokia|Opera Mini/i.test(
      navigator.userAgent
    )
      ? !0
      : !1;
  var Scrollbar = window.Scrollbar;
  var Init = {
    i: function (e) {
      Init.s();
      Init.methods();
    },
    s: function (e) {
      (this._window = $(window)),
        (this._document = $(document)),
        (this._body = $("body")),
        (this._html = $("html"));
    },
    methods: function (e) {
      Init.w();
      Init.BackToTop();
      Init.preloader();
      Init.wow();
      Init.header();
      Init.slick();
      Init.solutionblock();
      Init.formValidation();
      Init.contactForm();
      Init.checkBoxes();
      Init.dropdown();
      Init.showReview();
    },

    BackToTop: function () {
      var scrollToTopBtn = document.querySelector(".scrollToTopBtn");
      var rootElement = document.documentElement;
      function handleScroll() {
        var scrollTotal = rootElement.scrollHeight - rootElement.clientHeight;
        if (rootElement.scrollTop / scrollTotal > 0.05) {
          scrollToTopBtn.classList.add("showBtn");
        } else {
          scrollToTopBtn.classList.remove("showBtn");
        }
      }
      function scrollToTop() {
        rootElement.scrollTo({ top: 0, behavior: "smooth" });
      }
      scrollToTopBtn.addEventListener("click", scrollToTop);
      document.addEventListener("scroll", handleScroll);
    },

    preloader: function () {
      setTimeout(function () {
        $("#preloader").fadeOut("slow");
      }, 2400);
    },

    // Wow
    wow: function () {
      if ($(".wow").length) {
        var wow = new WOW({
          boxClass: "wow",
          animateClass: "animated",
          mobile: true,
          live: true,
        });
        wow.init();
      }
    },
    showReview: function () {
      $(".review-btn").on("click", function () {
        $(".review-btn").removeClass("te-button");
        var id = $(this).attr("data-atr");
        $(this).addClass("te-button");

        $(".review-block").hide("slow");
        $("#" + id).show("slow");
      });
    },
    teamMemberShow: function (e) {
      $(".member").on("click", function () {
        var id = $(this).attr("id");
        $(".member").removeClass("active");
        $(this).addClass("active");
        $(".member-details").hide("slow");
        $("." + id).show("slow");
      });
    },

    serviceShow: function (e) {
      $(".service_title").on("click", function () {
        var id = $(this).attr("id");
        $(".service_title").removeClass("active");
        $(this).addClass("active");
        $(".service-detail").hide("slow");
        $("." + id).show("slow");
      });
    },

    w: function (e) {
      if (isMobile) {
        $("body").addClass("is-mobile");
      }
    },

    header: function () {
      function dynamicCurrentMenuClass(selector) {
        let FileName = window.location.href.split("/").reverse()[0];
        selector.find("li").each(function () {
          let anchor = $(this).find("a");
          if ($(anchor).attr("href") == FileName) {
            $(this).addClass("current");
          }
        });
        selector.children("li").each(function () {
          if ($(this).find(".current").length) {
            $(this).addClass("current");
          }
        });
        if ("" == FileName) {
          selector.find("li").eq(0).addClass("current");
        }
      }
      if ($(".main-menu__list").length) {
        let mainNavUL = $(".main-menu__list");
        dynamicCurrentMenuClass(mainNavUL);
      }
      if ($(".main-menu__nav").length && $(".mobile-nav__container").length) {
        let navContent = document.querySelector(".main-menu__nav").innerHTML;
        let mobileNavContainer = document.querySelector(
          ".mobile-nav__container"
        );
        mobileNavContainer.innerHTML = navContent;
      }
      if ($(".sticky-header__content").length) {
        let navContent = document.querySelector(".main-menu").innerHTML;
        let mobileNavContainer = document.querySelector(
          ".sticky-header__content"
        );
        mobileNavContainer.innerHTML = navContent;
      }
      if ($(".mobile-nav__container .main-menu__list").length) {
        let dropdownAnchor = $(
          ".mobile-nav__container .main-menu__list .dropdown > a"
        );
        dropdownAnchor.each(function () {
          let self = $(this);
          let toggleBtn = document.createElement("BUTTON");
          toggleBtn.setAttribute("aria-label", "dropdown toggler");
          toggleBtn.innerHTML = "<i class='fa fa-angle-down'></i>";
          self.append(function () {
            return toggleBtn;
          });
          self.find("button").on("click", function (e) {
            e.preventDefault();
            let self = $(this);
            self.toggleClass("expanded");
            self.parent().toggleClass("expanded");
            self.parent().parent().children("ul").slideToggle();
          });
        });
      }
      if ($(".mobile-nav__toggler").length) {
        $(".mobile-nav__toggler").on("click", function (e) {
          e.preventDefault();
          $(".mobile-nav__wrapper").toggleClass("expanded");
          $("body").toggleClass("locked");
        });
      }
      $(window).on("scroll", function () {
        if ($("header").length) {
          var headerScrollPos = 130;
          var stricky = $("header");
          if ($(window).scrollTop() > headerScrollPos) {
            stricky.addClass("bg-sec shadow");
          } else {
            stricky.removeClass("bg-sec shadow");
          }
        }
      });
    },

    solutionblock: function () {
      $(".nav-item.active").each(function () {
        var imageIndex = $(this).data("image");
        $("#image-" + imageIndex).fadeIn(400);
      });

      $(".nav-item").on("click", function (event) {
        event.stopPropagation();

        var imageIndex = $(this).data("image");

        if ($(this).hasClass("active")) {
          return;
        } else {
          $(".nav-item.active")
            .removeClass("active")
            .find(".hidden")
            .slideUp(400);

          $(".image-container img").fadeOut(400);

          $(this).addClass("active").find(".hidden").slideDown(400);

          $("#image-" + imageIndex)
            .delay(400)
            .fadeIn(400);
        }
      });

      $(document).on("click", function () {});

      let counterShown = false;

      $(window).on("scroll", function () {
        let $block = $(".why-choose-block");

        if ($block.length && !counterShown) {
          let blockTop = $block.offset().top - window.innerHeight + 100;

          if ($(window).scrollTop() > blockTop) {
            $(".count").each(function () {
              var $this = $(this);
              var countTo = $this.attr("data-count");

              $({ countNum: $this.text() }).animate(
                { countNum: countTo },
                {
                  duration: 1500,
                  easing: "swing",
                  step: function () {
                    $this.text(Math.floor(this.countNum));
                  },
                  complete: function () {
                    $this.text(this.countNum);
                  },
                }
              );
            });

            counterShown = true;
          }
        }
      });
    },

    slick: function () {
      if ($(".testimonial-slider").length) {
        $(".testimonial-slider").slick({
          slidesToShow: 1,
          slidesToScroll: 1,
          autoplay: true,
          dots: false,
          centerMode: false,
          draggable: true,
          arrows: false,
          lazyLoad: "linear",
          speed: 800,
          autoplaySpeed: 2000,
        });
      }
      if ($(".challenge-slider").length) {
        $(".challenge-slider").slick({
          slidesToShow: 4,
          slidesToScroll: 2,
          autoplay: true,
          dots: false,
          centerMode: false,
          draggable: true,
          arrows: false,
          lazyLoad: "linear",
          speed: 800,
          autoplaySpeed: 2000,
        });
      }

      if ($(".blog-timeline-slider").length) {
        $(".blog-timeline-slider").slick({
          slidesToShow: 1,
          slidesToScroll: 1,
          touchMove: true,
          autoplay: false,
          arrows: false,
          fade: true,
          focusOnSelect: true,
          asNavFor: ".blog-timeline-slider-asnav",
          infinite: true,
        });
      }
      if ($(".blog-timeline-slider-asnav").length) {
        var sliderTimer = 5000;
        var $imageSlider = $(".blog-timeline-slider-asnav");
        $imageSlider.slick({
          infinite: true,
          touchMove: true,
          swipeToSlide: true,
          swipe: true,
          // vertical: true,
          // verticalSwiping: true,
          focusOnSelect: true,
          autoplay: false,
          autoplaySpeed: sliderTimer,
          asNavFor: ".blog-timeline-slider",
          speed: 1000,
          arrows: false,
          dots: false,
          // adaptiveHeight: true,
          pauseOnFocus: false,
          pauseOnHover: false,
        });

        function progressBar() {
          $(".slider-progress").find("span").removeAttr("style");
          $(".slider-progress").find("span").removeClass("active");
          setTimeout(function () {
            $(".slider-progress")
              .find("span")
              .css("transition-duration", sliderTimer / 1000 + "s")
              .addClass("active");
          }, 100);
        }
        progressBar();
        $imageSlider.on("beforeChange", function (e, slick) {
          progressBar();
        });
      }

      if ($(".brand-slider.slider-rightSlider").length) {
        $(".brand-slider.slider-rightSlider").slick({
          autoplay: true,
          autoplaySpeed: 0,
          speed: 5000,
          arrows: false,
          swipe: false,
          slidesToShow: 5,
          cssEase: "linear",
          pauseOnFocus: false,
          pauseOnHover: false,
          rtl: true,

          responsive: [
            {
              breakpoint: 1025,
              settings: {
                slidesToShow: 4,
              },
            },
            {
              breakpoint: 576,
              settings: {
                slidesToShow: 3,
              },
            },
          ],
        });
      }
      if ($(".brand-slider.slider-leftSlider").length) {
        $(".brand-slider.slider-leftSlider").slick({
          autoplay: true,
          autoplaySpeed: 0,
          speed: 5000,
          arrows: false,
          swipe: false,
          slidesToShow: 5,
          cssEase: "linear",
          pauseOnFocus: false,
          pauseOnHover: false,
          ltr: true,
          responsive: [
            {
              breakpoint: 1025,
              settings: {
                slidesToShow: 4,
              },
            },

            {
              breakpoint: 576,
              settings: {
                slidesToShow: 3,
              },
            },
          ],
        });
      }

      $(".slider").slick({
        infinite: true,
        arrows: false,
        dots: true,
        autoplay: false,
        speed: 900,
        autoplaySpeed: 2600,
        slidesToShow: 1,
        slidesToScroll: 1,
      });

      var percentTime;
      var tick;
      var time = 1;
      var progressBarIndex = 0;

      var progress = $(".inProgress");

      $(".progressBarContainer .progressBar").each(function (index) {
        var progress = "<div class='inProgress inProgress" + index + "'></div>";
        $(this).html(progress);
      });

      function startProgressbar() {
        resetProgressbar();
        percentTime = 0;
        tick = setInterval(interval, 10);
      }

      function interval() {
        if (
          $(
            '.slider .slick-track div[data-slick-index="' +
              progressBarIndex +
              '"]'
          ).attr("aria-hidden") === "true"
        ) {
          progressBarIndex = $(
            '.slider .slick-track div[aria-hidden="false"]'
          ).data("slickIndex");

          console.log(progressBarIndex);

          if (progressBarIndex == 1) {
            $(".inProgress0").addClass("on");
            $(".inProgress1").removeClass("on");
          } else if (progressBarIndex == 2) {
            $(".inProgress0").addClass("on");
            $(".inProgress1").addClass("on");
          } else if (progressBarIndex == 0) {
            $(".inProgress0").removeClass("on");
            $(".inProgress1").removeClass("on");
          }
          startProgressbar();
        } else {
          percentTime += 1 / (time + 2);
          $(".inProgress" + progressBarIndex).css({
            width: percentTime + "%",
          });
          if (percentTime >= 100) {
            $(".single-item").slick("slickNext");

            if (progressBarIndex == 0) {
              $(".inProgress0").addClass("on");
            } else if (progressBarIndex == 1) {
              $(".inProgress0").addClass("on");
              $(".inProgress1").addClass("on");
            } else if (progressBarIndex == 2) {
              $(".inProgress0").removeClass("on");
              $(".inProgress1").removeClass("on");
            }

            progressBarIndex++;

            if (progressBarIndex > 2) {
              progressBarIndex = 0;
            }
            startProgressbar();
          }
        }
      }

      function resetProgressbar() {
        $(".inProgress").css({
          width: 0 + "%",
        });
        clearInterval(tick);
      }
      startProgressbar();

      $(".progressBarContainer div").click(function () {
        clearInterval(tick);
        var goToThisIndex = $(this).find("span").data("slickIndex");
        $(".single-item").slick("slickGoTo", goToThisIndex, false);
        startProgressbar();
      });

      $(".btn-prev").click(function () {
        var $this = $(this).attr("data-slide");
        $("." + $this).slick("slickPrev");
      });
      $(".btn-next").click(function () {
        var $this = $(this).attr("data-slide");
        $("." + $this).slick("slickNext");
      });
    },
    checkBoxes: function () {
      $(".sub-checkboxes").hide();
      $(".arrow-block").click(function () {
        var subCheckboxes = $(this).next(".sub-checkboxes");
        var chevronIcon = $(this).find("i");
        subCheckboxes.slideToggle("fast");
        chevronIcon.toggleClass("fa-chevron-down fa-chevron-up");
      });
      $(".check-block, .sub-check-box").click(function (event) {
        event.stopPropagation();
      });

      if ($(".customer-container").length) {
        $(".signin-button").click(function () {
          $(".sign-form").slideToggle();
        });
      }
    },
    dropdown: function () {
      const selectedAll = document.querySelectorAll(".wrapper-dropdown");

      selectedAll.forEach((selected) => {
        const optionsContainer = selected.children[2];
        const optionsList = selected.querySelectorAll(
          "div.wrapper-dropdown li"
        );

        selected.addEventListener("click", () => {
          let arrow = selected.children[1];

          if (selected.classList.contains("active")) {
            handleDropdown(selected, arrow, false);
          } else {
            let currentActive = document.querySelector(
              ".wrapper-dropdown.active"
            );

            if (currentActive) {
              let anotherArrow = currentActive.children[1];
              handleDropdown(currentActive, anotherArrow, false);
            }

            handleDropdown(selected, arrow, true);
          }
        });

        // update the display of the dropdown
        for (let o of optionsList) {
          o.addEventListener("click", () => {
            selected.querySelector(".selected-display").innerHTML = o.innerHTML;
          });
        }
      });

      // check if anything else ofther than the dropdown is clicked
      window.addEventListener("click", function (e) {
        if (e.target.closest(".wrapper-dropdown") === null) {
          closeAllDropdowns();
        }
      });

      // close all the dropdowns
      function closeAllDropdowns() {
        const selectedAll = document.querySelectorAll(".wrapper-dropdown");
        selectedAll.forEach((selected) => {
          const optionsContainer = selected.children[2];
          let arrow = selected.children[1];

          handleDropdown(selected, arrow, false);
        });
      }

      // open all the dropdowns
      function handleDropdown(dropdown, arrow, open) {
        if (open) {
          arrow.classList.add("rotated");
          dropdown.classList.add("active");
        } else {
          arrow.classList.remove("rotated");
          dropdown.classList.remove("active");
        }
      }
    },


    formValidation: function () {
      if ($(".contact-form").length) {
        $(".contact-form").validate();
      }
      if ($(".login-form").length) {
        $(".login-form").validate();
      }
    },
    contactForm: function () {
      $(".contact-form").on("submit", function (e) {
        e.preventDefault();
        if ($(".contact-form").valid()) {
          var _self = $(this);
          _self
            .closest("div")
            .find('button[type="submit"]')
            .attr("disabled", "disabled");
          var data = $(this).serialize();
          $.ajax({
            url: "contact.php",
            type: "post",
            dataType: "json",
            data: data,
            success: function (data) {
              $(".contact-form").trigger("reset");
              _self.find('button[type="submit"]').removeAttr("disabled");
              if (data.success) {
                document.getElementById("alert-message").innerHTML =
                  "<h5 class='color-primary mt-16 mb-16'>Email Sent Successfully</h5>";
              } else {
                document.getElementById("alert-message").innerHTML =
                  "<h5 class='color-primary mt-16 mb-16'>There is an error</h5>";
              }
              $("#messages").show("slow");
              $("#messages").slideDown("slow");
              setTimeout(function () {
                $("#messages").slideUp("hide");
                $("#messages").hide("slow");
              }, 4000);
            },
          });
        } else {
          return !1;
        }
      });
    },
  };
  Init.i();
})(window, document, jQuery);