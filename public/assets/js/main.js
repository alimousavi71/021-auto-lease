/**
 * Header Connect
 * retinaLogo
 * ajaxContactForm
 * headerFixed
 * select js
 * mobileNav
 * alertBox
 * loadmore
 */

(function ($) {
    "use strict";

    var themesflatTheme = {
        // Main init function
        init: function () {
            this.config();
            this.events();
        },

        // Define vars for caching
        config: function () {
            this.config = {
                $window: $(window),
                $document: $(document),
            };
        },

        // Events
        events: function () {
            var self = this;

            // Run on document ready
            self.config.$document.on("ready", function () {
                // Retina Logos
                self.retinaLogo();
            });

            // Run on Window Load
            self.config.$window.on("load", function () {});
        },
    }; // end themesflatTheme

    // Start things up
    themesflatTheme.init();

    var retinaLogos = function () {
        var retina = window.devicePixelRatio > 1 ? true : false;
        if (retina) {
            $("#site-logo-inner").find("img").attr({
                src: "assets/images/logo/logo@2x.png",
                width: "197",
                height: "48",
            });

            $("#logo-footer.style").find("img").attr({
                src: "assets/images/logo/logo-footer@2x.png",
                width: "197",
                height: "48",
            });
        }
    };

    var ajaxContactForm = function () {
        $("#contactform,#commentform").each(function () {
            $(this).validate({
                submitHandler: function (form) {
                    var $form = $(form),
                        str = $form.serialize(),
                        loading = $("<div />", { class: "loading" });

                    $.ajax({
                        type: "POST",
                        url: $form.attr("action"),
                        data: str,
                        beforeSend: function () {
                            $form
                                .find(".form-submit,comment-form")
                                .append(loading);
                        },
                        success: function (msg) {
                            var result, cls;
                            if (msg === "Success") {
                                result =
                                    "Message Sent Successfully To Email Administrator. ( You can change the email management a very easy way to get the message of customers in the user manual )";
                                cls = "msg-success";
                            } else {
                                result = "Error sending email.";
                                cls = "msg-error";
                            }

                            $form.prepend(
                                $("<div />", {
                                    class: "flat-alert " + cls,
                                    text: result,
                                }).append(
                                    $(
                                        '<a class="close" href="#"><i class="fa fa-close"></i></a>'
                                    )
                                )
                            );

                            $form.find(":input").not(".submit").val("");
                        },
                        complete: function (xhr, status, error_thrown) {
                            $form.find(".loading").remove();
                        },
                    });
                },
            });
        }); // each contactform
    };

    var headerFixed = function () {
        if ($("body").hasClass("header-fixed")) {
            var nav = $(".header-lower");
            if (nav.length) {
                var offsetTop = nav.offset().top,
                    headerHeight = nav.height(),
                    injectSpace = $("<div>", {
                        height: headerHeight,
                    }).insertAfter(nav);
                injectSpace.hide();

                $(window).on("load scroll", function () {
                    if ($(window).scrollTop() > offsetTop + headerHeight) {
                        nav.addClass("is-fixed");
                        injectSpace.show();
                    } else {
                        nav.removeClass("is-fixed");
                        injectSpace.hide();
                    }

                    if ($(window).scrollTop() > 300) {
                        nav.addClass("is-small");
                    } else {
                        nav.removeClass("is-small");
                    }
                });
            }
        }
    };

    //=========NICE SELECT=========
    $(".select_js").niceSelect();

    //Submenu Dropdown Toggle
    if ($(".main-header li.dropdown2 ul").length) {
        $(".main-header li.dropdown2").append(
            '<div class="dropdown2-btn"></div>'
        );

        //Dropdown Button
        $(".main-header li.dropdown2 .dropdown2-btn").on("click", function () {
            $(this).prev("ul").slideToggle(500);
        });

        //Disable dropdown parent link
        $(".navigation li.dropdown2 > a").on("click", function (e) {
            e.preventDefault();
        });

        //Disable dropdown parent link
        $(
            ".main-header .navigation li.dropdown2 > a,.hidden-bar .side-menu li.dropdown2 > a"
        ).on("click", function (e) {
            e.preventDefault();
        });

        $(".price-block .features .arrow").on("click", function (e) {
            $(e.target.offsetParent.offsetParent.offsetParent).toggleClass(
                "active-show-hidden"
            );
        });
    }

    // Mobile Nav Hide Show
    if ($(".mobile-menu").length) {
        //$('.mobile-menu .menu-box').mCustomScrollbar();

        var mobileMenuContent = $(".main-header .nav-outer .main-menu").html();
        $(".mobile-menu .menu-box .menu-outer").append(mobileMenuContent);
        $(".sticky-header .main-menu").append(mobileMenuContent);

        //Hide / Show Submenu
        $(".mobile-menu .navigation > li.dropdown2 > .dropdown2-btn").on(
            "click",
            function (e) {
                e.preventDefault();
                var target = $(this).parent("li").children("ul");

                if ($(target).is(":visible")) {
                    $(this).parent("li").removeClass("open");
                    $(target).slideUp(500);
                    $(this)
                        .parents(".navigation")
                        .children("li.dropdown2")
                        .removeClass("open");
                    $(this)
                        .parents(".navigation")
                        .children("li.dropdown2 > ul")
                        .slideUp(500);
                    return false;
                } else {
                    $(this)
                        .parents(".navigation")
                        .children("li.dropdown2")
                        .removeClass("open");
                    $(this)
                        .parents(".navigation")
                        .children("li.dropdown2")
                        .children("ul")
                        .slideUp(500);
                    $(this).parent("li").toggleClass("open");
                    $(this).parent("li").children("ul").slideToggle(500);
                }
            }
        );

        //3rd Level Nav
        $(
            ".mobile-menu .navigation > li.dropdown2 > ul  > li.dropdown2 > .dropdown2-btn"
        ).on("click", function (e) {
            e.preventDefault();
            var targetInner = $(this).parent("li").children("ul");

            if ($(targetInner).is(":visible")) {
                $(this).parent("li").removeClass("open");
                $(targetInner).slideUp(500);
                $(this)
                    .parents(".navigation > ul")
                    .find("li.dropdown2")
                    .removeClass("open");
                $(this)
                    .parents(".navigation > ul")
                    .find("li.dropdown > ul")
                    .slideUp(500);
                return false;
            } else {
                $(this)
                    .parents(".navigation > ul")
                    .find("li.dropdown2")
                    .removeClass("open");
                $(this)
                    .parents(".navigation > ul")
                    .find("li.dropdown2 > ul")
                    .slideUp(500);
                $(this).parent("li").toggleClass("open");
                $(this).parent("li").children("ul").slideToggle(500);
            }
        });

        //Menu Toggle Btn
        $(".mobile-nav-toggler").on("click", function () {
            $("body").addClass("mobile-menu-visible");
        });

        //Menu Toggle Btn
        $(".mobile-menu .menu-backdrop, .close-btn").on("click", function () {
            $("body").removeClass("mobile-menu-visible");
            $(".mobile-menu .navigation > li").removeClass("open");
            $(".mobile-menu .navigation li ul").slideUp(0);
        });

        $(document).keydown(function (e) {
            if (e.keyCode === 27) {
                $("body").removeClass("mobile-menu-visible");
                $(".mobile-menu .navigation > li").removeClass("open");
                $(".mobile-menu .navigation li ul").slideUp(0);
            }
        });
    }

    var alertBox = function () {
        $(document).on("click", ".close", function (e) {
            $(this).closest(".flat-alert").remove();
            e.preventDefault();
        });
    };

    // Smooth scrolling for anchor links
    var smoothScroll = function () {
        $('a[href*="#"]:not([href="#"])').on("click", function (e) {
            if (
                location.pathname.replace(/^\//, "") ==
                    this.pathname.replace(/^\//, "") &&
                location.hostname == this.hostname
            ) {
                var target = $(this.hash);
                target = target.length
                    ? target
                    : $("[name=" + this.hash.slice(1) + "]");
                if (target.length) {
                    e.preventDefault();

                    // Close mobile menu if open
                    if ($("body").hasClass("mobile-menu-visible")) {
                        $("body").removeClass("mobile-menu-visible");
                        $(".mobile-menu .navigation > li").removeClass("open");
                        $(".mobile-menu .navigation li ul").slideUp(0);
                    }

                    $("html, body").animate(
                        {
                            scrollTop: target.offset().top - 80, // Offset for fixed header
                        },
                        800,
                        "easeInOutQuart"
                    );

                    // Update active state after scrolling
                    setTimeout(function () {
                        updateTestimonialActiveState();
                    }, 850);

                    // Update URL hash without triggering scroll
                    if (history.pushState) {
                        history.pushState(null, null, this.hash);
                    }
                }
            }
        });

        // Handle direct hash links on page load
        if (window.location.hash) {
            var target = $(window.location.hash);
            if (target.length) {
                setTimeout(function () {
                    $("html, body").animate(
                        {
                            scrollTop: target.offset().top - 80,
                        },
                        800,
                        "easeInOutQuart"
                    );
                }, 100);
            }
        }

        // Handle active state for testimonials link
        function updateTestimonialActiveState() {
            if (
                window.location.hash === "#testimonials" &&
                window.location.pathname === "/"
            ) {
                $(".testimonial-nav-item").addClass("current");
            } else {
                $(".testimonial-nav-item").removeClass("current");
            }
        }

        // Update active state on page load
        updateTestimonialActiveState();

        // Update active state when hash changes
        $(window).on("hashchange", function () {
            updateTestimonialActiveState();
        });
    };

    // Dom Ready
    $(function () {
        $(window).on("load resize", function () {
            retinaLogos();
        });
        headerFixed();
        ajaxContactForm();
        alertBox();
        smoothScroll();
    });
})(jQuery);
