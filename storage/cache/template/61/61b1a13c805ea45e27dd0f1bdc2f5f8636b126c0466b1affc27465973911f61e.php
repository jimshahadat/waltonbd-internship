<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* extension/blueberry/catalog/view/template/common/header.twig */
class __TwigTemplate_631e2d7cbd3d819a7c6d62e1d2ce4010a3a657adee6dc3576cb82763eed8205a extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!DOCTYPE html>
<html dir=\"";
        // line 2
        yield ($context["direction"] ?? null);
        yield "\" lang=\"";
        yield ($context["lang"] ?? null);
        yield "\">
<head>
\t<meta charset=\"UTF-8\"/>
\t<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
\t<meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
\t<title>";
        // line 7
        yield ($context["title"] ?? null);
        yield "</title>
\t<base href=\"";
        // line 8
        yield ($context["base"] ?? null);
        yield "\"/>
\t";
        // line 9
        if (($context["description"] ?? null)) {
            // line 10
            yield "\t\t<meta name=\"description\" content=\"";
            yield ($context["description"] ?? null);
            yield "\"/>
\t";
        }
        // line 12
        yield "\t";
        if (($context["keywords"] ?? null)) {
            // line 13
            yield "\t\t<meta name=\"keywords\" content=\"";
            yield ($context["keywords"] ?? null);
            yield "\"/>
\t";
        }
        // line 15
        yield "\t<link href=\"";
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/favicon/favicon.png\" rel=\"icon\"/>

\t<!-- My custom styles -->
\t<link rel=\"stylesheet\" href=\"";
        // line 18
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/stylesheet/assets/css/vendor/remixicon.css\">
\t<link rel=\"stylesheet\" href=\"";
        // line 19
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/stylesheet/assets/css/vendor/aos.css\">
\t<link rel=\"stylesheet\" href=\"";
        // line 20
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/stylesheet/assets/css/vendor/swiper-bundle.min.css\">
\t<link rel=\"stylesheet\" href=\"";
        // line 21
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/stylesheet/assets/css/vendor/owl.carousel.min.css\">
\t<link rel=\"stylesheet\" href=\"";
        // line 22
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/stylesheet/assets/css/vendor/slick.min.css\">
\t<link rel=\"stylesheet\" href=\"";
        // line 23
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/stylesheet/assets/css/vendor/animate.min.css\">
\t<link rel=\"stylesheet\" href=\"";
        // line 24
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/stylesheet/assets/css/vendor/jquery-range-ui.css\">

\t<!-- tailwindcss -->
\t<script src=\"";
        // line 27
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/vendor/tailwindcss3.4.5.js\"></script>
\t<!-- <script src=\"";
        // line 28
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/common.js\"></script> -->

\t<!-- Main Style -->
\t<link rel=\"stylesheet\" href=\"";
        // line 31
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/stylesheet/assets/css/style.css\">
\t<!-- Custom Style -->
\t<link rel=\"stylesheet\" href=\"";
        // line 33
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/stylesheet/assets/css/customstyle.css\">

\t<!-- My Theme JS -->
\t<script src=\"";
        // line 36
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/vendor/jquery.min.js\"></script>

</head>
<body>
\t<!-- Loader -->
   ";
        // line 45
        yield "  <!-- Header -->
    <header class=\"bb-header relative z-[5] border-b-[1px] border-solid border-[#eee]\">
        <div class=\"top-header bg-[#001531] py-[6px] max-[991px]:hidden\">
            <div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
                <div class=\"flex flex-wrap w-full\">
                    <div class=\"w-full px-[12px]\">
                        <div class=\"inner-top-header flex justify-between\">
                            <div class=\"col-left-bar\">
                                <a href=\"tel:08000016267\" class=\"transition-all duration-[0.3s] ease-in-out font-Poppins font-light text-[14px] text-[#fff] leading-[28px] tracking-[0.03rem]\">Call: 16267/08000016267</a>
                            </div>
                            <div class=\"col-right-bar flex\">
                                <div class=\"cols px-[12px]\">
                                    <a href=\"contact\" class=\"transition-all duration-[0.3s] ease-in-out font-Poppins text-[14px] text-[#fff] font-light leading-[28px] tracking-[0.03rem]\">Contact Us</a>
                                </div>
                                <div class=\"cols px-[12px]\">
                                    <div class=\"custom-dropdown relative z-50\">
                                        <a class=\"bb-dropdown-toggle transition-all duration-[0.3s] ease-in-out font-Poppins text-[14px] text-[#fff] relative pr-[15px] font-light leading-[28px] tracking-[0.03rem]\" href=\"#\">Language</a>
                                        <ul class=\"dropdown transition-all duration-[0.3s] ease-in-out min-w-[150px] py-[10px] px-[10px] mt-[25px] absolute z-[16] text-left opacity-[0] invisible left-[0] right-[auto] bg-[#fff] block border-[1px] border-solid border-[#eee] block rounded-[10px]\">
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"javascript:void(0)\" class=\"transition-all duration-[0.3s] ease-in-out text-[13px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">English</a></li>
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"javascript:void(0)\" class=\"transition-all duration-[0.3s] ease-in-out text-[13px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Bangla</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id=\"bottom-header\" class=\"bottom-header py-[10px] bg-white transition-all duration-300 ease-in-out\">
            <div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
                <div class=\"flex flex-wrap w-full\">
                    <div class=\"w-full px-[12px]\">
                        <div class=\"inner-bottom-header flex justify-between max-[767px]:flex-col\">
                            <div class=\"cols bb-logo-detail flex max-[767px]:justify-between\">
                                <!-- Header Logo Start -->
                                <div class=\"header-logo flex items-center max-[575px]:justify-center\">
                                    <a href=\"";
        // line 82
        yield ($context["base"] ?? null);
        yield "\">
                                        <img src=\"extension/blueberry/catalog/view/img/logo/logo-white.png\" alt=\"logo\" class=\"light w-[200px] max-[991px]:w-[120px] block\">
                                        <img src=\"extension/blueberry/catalog/view/img/logo/logo.png\" alt=\"logo\" class=\"dark w-[100px] max-[991px]:w-[70px] hidden\">
                                    </a>
                                </div>
                                <!-- Header Logo End -->
                               
                                <div class=\"d-flex items-center hidden max-[767px]:flex max-[767px]:ml-[20px]\">
                                    ";
        // line 102
        yield "
                                     ";
        // line 108
        yield "
                                    ";
        // line 114
        yield "                                    <!-- Compare -->
                                    <a href=\"";
        // line 115
        yield ($context["compare"] ?? null);
        yield "\" id=\"compare-header-mobile\" class=\"relative mr-5 ";
        if ((($context["compare_total"] ?? null) > 0)) {
            yield "inline-flex";
        } else {
            yield "hidden";
        }
        yield "\">
                                        <svg xmlns=\"http://www.w3.org/2000/svg\"
                                            viewBox=\"0 0 24 24\"
                                            width=\"24\"
                                            height=\"24\"
                                            fill=\"none\"
                                            stroke=\"currentColor\"
                                            stroke-width=\"2\"
                                            stroke-linecap=\"round\"
                                            stroke-linejoin=\"round\">
                                            <circle cx=\"6\" cy=\"5\" r=\"2\"/>
                                            <circle cx=\"18\" cy=\"19\" r=\"2\"/>
                                            <path d=\"M6 7v12h8\"/>
                                            <path d=\"M14 19l-2-2\"/>
                                            <path d=\"M14 19l-2 2\"/>
                                            <path d=\"M18 17V5H10\"/>
                                            <path d=\"M10 5l2-2\"/>
                                            <path d=\"M10 5l2 2\"/>
                                        </svg>
                                        <span id=\"compare-header-total\"
                                            class=\"absolute -top-[6px] -right-[8px]
                                                w-[16px] h-[16px]
                                                rounded-full
                                                bg-[#FF1E1E]
                                                text-white
                                                text-[12px]
                                                font-bold
                                                flex items-center justify-center
                                                leading-none
                                                border border-white\">
                                            ";
        // line 145
        yield ($context["compare_total"] ?? null);
        yield "
                                        </span>
                                    </a>
                                    <!-- Language -->
                                    <div class=\"custom-dropdown relative mr-5\">
                                        <a class=\"bb-dropdown-toggle flex gap-2 items-center transition-all duration-[0.3s] ease-in-out font-Poppins text-[18px] text-[#3d4750] relative pr-[15px] font-light leading-[28px] tracking-[0.03rem] font-medium\" href=\"#\">
                                            <svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 60 60\" width=\"20\" height=\"20\">
                                            <defs>
                                                <clipPath id=\"circle\">
                                                <circle cx=\"30\" cy=\"30\" r=\"30\"/>
                                                </clipPath>
                                            </defs>
                                            <g clip-path=\"url(#circle)\">
                                                <rect width=\"60\" height=\"60\" fill=\"#012169\"/>
                                                <path d=\"M0 0L60 60M60 0L0 60\" stroke=\"#FFF\" stroke-width=\"12\"/>
                                                <path d=\"M0 0L60 60M60 0L0 60\" stroke=\"#C8102E\" stroke-width=\"6\"/>
                                                <rect x=\"24\" width=\"12\" height=\"60\" fill=\"#FFF\"/>
                                                <rect y=\"24\" width=\"60\" height=\"12\" fill=\"#FFF\"/>
                                                <rect x=\"27\" width=\"6\" height=\"60\" fill=\"#C8102E\"/>
                                                <rect y=\"27\" width=\"60\" height=\"6\" fill=\"#C8102E\"/>
                                            </g>
                                            </svg> EN
                                        </a>
                                        <ul class=\"dropdown transition-all duration-[0.3s] ease-in-out min-w-[250px] py-[10px] px-[10px] mt-[25px] absolute z-[16] text-right opacity-[0] invisible !left-auto !right-[0] bg-[#fff] block border-[1px] border-solid border-[#eee] block rounded-[10px]\" style=\"left:auto !important; right:0 !important; text-align: end !important;\">
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"> <a href=\"#\"
                                            class=\"!flex items-center justify-end gap-2 px-4 py-2 text-[14px] text-[#686e7d\">
                                                <span>EN</span>
                                                <svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 60 60\" width=\"20\" height=\"20\">
                                                    <defs>
                                                        <clipPath id=\"uk-flag2\">
                                                            <circle cx=\"30\" cy=\"30\" r=\"30\"/>
                                                        </clipPath>
                                                    </defs>
                                                    <g clip-path=\"url(#uk-flag2)\">
                                                        <rect width=\"60\" height=\"60\" fill=\"#012169\"/>
                                                        <path d=\"M0 0L60 60M60 0L0 60\" stroke=\"#FFF\" stroke-width=\"12\"/>
                                                        <path d=\"M0 0L60 60M60 0L0 60\" stroke=\"#C8102E\" stroke-width=\"6\"/>
                                                        <rect x=\"24\" width=\"12\" height=\"60\" fill=\"#FFF\"/>
                                                        <rect y=\"24\" width=\"60\" height=\"12\" fill=\"#FFF\"/>
                                                        <rect x=\"27\" width=\"6\" height=\"60\" fill=\"#C8102E\"/>
                                                        <rect y=\"27\" width=\"60\" height=\"6\" fill=\"#C8102E\"/>
                                                    </g>
                                                </svg>
                                            </a></li>
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"#\"
                                            class=\"!flex items-center justify-end gap-2 px-4 py-2 text-[14px] text-[#686e7d]\">
                                            <span>BN</span>
                                            <svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 64 64\" width=\"20\" height=\"20\">
                                                <circle cx=\"32\" cy=\"32\" r=\"32\" fill=\"#006A4E\"/>
                                                <circle cx=\"32\" cy=\"32\" r=\"14\" fill=\"#F42A41\"/>
                                            </svg>
                                        </a></li>
                                            
                                    </div>
                                    <!-- Search Icon -->
                                    <a href=\"javascript:void(0)\" id=\"mobile-search-toggle\">
                                        <i class=\"ri-search-line text-[26px] text-[#6c7fd8]\"></i>
                                    </a>
                                    
                                </div>
                            </div>
                            <div id=\"mobile-search-wrapper\" style=\"display:none;\">
                                ";
        // line 207
        yield ($context["search"] ?? null);
        yield "
                            </div>
                            <div class=\"cols flex justify-center max-[767px]:hidden\">
                                ";
        // line 210
        yield ($context["search"] ?? null);
        yield "
                            </div>
                            <div class=\"cols bb-icons flex justify-center\">
                                <div class=\"bb-flex-justify max-[575px]:flex max-[575px]:justify-between\">
                                    <div class=\"bb-header-buttons h-full flex justify-end items-center\">
                                        <div class=\"bb-acc-drop relative\">
                                            <a href=\"about\" class=\"bb-header-btn bb-header-user dropdown-toggle bb-user-toggle transition-all duration-[0.3s] ease-in-out relative flex w-[auto] items-center whitespace-nowrap ml-[30px] max-[1199px]:ml-[20px] max-[767px]:ml-[0]\" title=\"Account\">
                                                <div class=\"bb-btn-desc flex flex-col ml-[10px] max-[1199px]:hidden\">
                                                    <span class=\"bb-btn-title font-Poppins transition-all duration-[0.3s] ease-in-out text-[12px] leading-[1] text-[#3d4750] mb-[4px] tracking-[0.6px] capitalize font-medium whitespace-nowrap\">About Us</span>
                                                </div>
                                            </a>
                                        </div>
                                        <a href=\"blog\" class=\"bb-header-btn bb-wish-toggle transition-all duration-[0.3s] ease-in-out relative flex w-[auto] items-center ml-[30px] max-[1199px]:ml-[20px]\" title=\"Wishlist\">
                                            <div class=\"bb-btn-desc flex flex-col ml-[10px] max-[1199px]:hidden\">
                                                <span class=\"bb-btn-title font-Poppins transition-all duration-[0.3s] ease-in-out text-[12px] leading-[1] text-[#3d4750] mb-[4px] tracking-[0.6px] capitalize font-medium whitespace-nowrap\">Blog</span>
                                            </div>
                                        </a>
                                         <div class=\"custom-dropdown relative z-[5] ml-[30px] max-[1199px]:ml-[20px] hidden min-[991px]:flex\">
                                            <a class=\"bb-dropdown-toggle transition-all duration-[0.3s] ease-in-out font-Poppins text-[12px] text-[#3d4750] relative pr-[15px] font-light leading-[28px] tracking-[0.03rem] font-medium\" href=\"#\">Support</a>
                                            <ul class=\"dropdown transition-all duration-[0.3s] ease-in-out min-w-[250px] py-[10px] px-[10px] mt-[25px] absolute z-[16] text-right opacity-[0] invisible !left-auto !right-[0] bg-[#fff] block border-[1px] border-solid border-[#eee] block rounded-[10px]\" style=\"left:auto !important; right:0 !important; text-align: end !important; margin-top: 50px !important;\">
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"tel:08000016267\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">16267/08000016267</a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"sales-outlet\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Store Locator </a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"plaza-list\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Sales Outlets </a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"sales-outlet\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Customer Care</a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"service-request\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Service Request </a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"csm-status\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Service Status </a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"about-product-registration\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">About Product Registration </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class=\"bb-main-menu-desk bg-[#fff] py-[5px] border-t-[1px] border-solid border-[#eee] max-[991px]:hidden\">
            <div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
                <div class=\"flex flex-wrap w-full\">
                    <div class=\"w-full px-[12px]\">
                        <div class=\"bb-inner-menu-desk flex max-[1199px]:relative max-[991px]:justify-between h-[45px]\">
                            ";
        // line 257
        yield "                            <button class=\"navbar-toggler shadow-none hidden\" type=\"button\" data-bs-toggle=\"collapse\"
                                data-bs-target=\"#navbarSupportedContent\" aria-controls=\"navbarSupportedContent\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
                                <i class=\"ri-menu-2-line\"></i>
                            </button>
                            <div class=\"bb-main-menu relative flex flex-[auto] justify-start max-[991px]:hidden\" id=\"navbarSupportedContent\">
                                <ul class=\"navbar-nav flex flex-wrap flex-row \">
                                    <li class=\"nav-item flex items-center font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem] mr-[35px]\">
                                        <a class=\"nav-link p-[0] font-Poppins leading-[28px] text-[15px] font-medium text-[#3d4750] tracking-[0.03rem] block\" href=\"index.php\">Home</a>
                                    </li>
                                    <li class=\"nav-item bb-main-dropdown flex items-center mr-[45px]\">
                                        <a class=\"nav-link bb-dropdown-item font-Poppins relative p-[0] leading-[28px] text-[15px] font-medium text-[#3d4750] block tracking-[0.03rem]\" href=\"javascript:void(0)\">Categories</a>
                                        <ul class=\"mega-menu min-w-full transition-all duration-[0.3s] ease-in-out mt-[25px] pl-[30px] absolute top-[40px] z-[16] text-left opacity-[0] invisible left-[0] right-[auto] bg-[#fff] border-[1px] border-solid border-[#eee] flex flex-col rounded-[10px]\">
                                            ";
        // line 269
        yield ($context["menu"] ?? null);
        yield "
                                        </ul>
                                    </li>
                                    <li class=\"nav-item flex items-center mr-[45px]\">
                                        <a class=\"nav-link font-Poppins  p-[0] leading-[28px] text-[15px] font-medium tracking-[0.03rem] text-[#3d4750] flex\" href=\"https://waltonplaza.com.bd\" target=\"_blank\">
                                            Walton Plaza
                                        </a>
                                    </li>
                                    <li class=\"nav-item flex items-center\">
                                        <a class=\"nav-link font-Poppins  p-[0] leading-[28px] text-[15px] font-medium tracking-[0.03rem] text-[#3d4750] flex\" href=\"\">
                                            How to & Tips
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class=\"bb-mobile-menu-overlay fixed inset-0 bg-black/80 z-[16]\" style=\"display:none;\"></div>
        <div id=\"bb-mobile-menu\" class=\"bb-mobile-menu transition-all duration-[0.3s] ease-in-out w-[340px] h-[calc(100vh-100px)] pt-[15px] px-[20px] pb-[20px] fixed top-[60px] right-[auto] left-[0] bg-[#fff] translate-x-[-100%] flex flex-col z-[40] overflow-auto max-[480px]:w-[300px]\">
            <div class=\"bb-menu-title w-full pb-[10px] flex flex-wrap justify-between\">
                <span class=\"menu_title font-Poppins flex items-center text-[16px] text-[#3d4750] font-semibold leading-[26px] tracking-[0.02rem]\">All Categories</span>
                <button type=\"button\" class=\"bb-close-common-btn bb-close-menu transition-all duration-[0.3s] ease-in-out w-[25px] h-[25px] absolute top-[15px] right-[-0px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>
            </div>
            <div class=\"bb-menu-inner\">
                <div class=\"bb-menu-content !mb-30\">
                    <ul>
                        ";
        // line 298
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["mobile_categories"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 299
            yield "                        <li class=\"relative\">
                            ";
            // line 300
            if (CoreExtension::getAttribute($this->env, $this->source, $context["category"], "children", [], "any", false, false, false, 300)) {
                // line 301
                yield "                            <a href=\"javascript:void(0)\" class=\"bb-mobile-cat-toggle transition-all duration-[0.3s] ease-in-out mb-[12px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[28px] tracking-[0.03rem] flex justify-between items-center\">
                                ";
                // line 302
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 302);
                yield "
                            </a>
                            <ul class=\"sub-menu w-full min-w-[auto] p-[0] mb-[10px] static hidden opacity-[1]\">
                                <li class=\"relative\">
                                    <a href=\"";
                // line 306
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "href", [], "any", false, false, false, 306);
                yield "\" class=\"font-Poppins leading-[28px] tracking-[0.03rem] transition-all duration-[0.3s] ease-in-out font-normal pl-[30px] text-[14px] text-[#6c7fd8] mb-[0] capitalize block py-[12px]\">All ";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 306);
                yield "</a>
                                </li>
                                ";
                // line 308
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "children", [], "any", false, false, false, 308));
                foreach ($context['_seq'] as $context["_key"] => $context["child"]) {
                    // line 309
                    yield "                                <li class=\"relative\">
                                    <a href=\"";
                    // line 310
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["child"], "href", [], "any", false, false, false, 310);
                    yield "\" class=\"font-Poppins leading-[28px] tracking-[0.03rem] transition-all duration-[0.3s] ease-in-out font-normal pl-[30px] text-[14px] text-[#777] mb-[0] capitalize block py-[12px]\">";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["child"], "name", [], "any", false, false, false, 310);
                    yield "</a>
                                </li>
                                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['child'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 313
                yield "                            </ul>
                            ";
            } else {
                // line 315
                yield "                            <a href=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "href", [], "any", false, false, false, 315);
                yield "\" class=\"transition-all duration-[0.3s] ease-in-out mb-[12px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[28px] tracking-[0.03rem]\">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 315);
                yield "</a>
                            ";
            }
            // line 317
            yield "                        </li>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 319
        yield "                    </ul>
                </div>
            </div>
        </div>
    </header>
    <script>
    \$(document).on('click', '.bb-mobile-cat-toggle', function () {
        var \$li = \$(this).closest('li');
        var \$sub = \$li.find('.sub-menu');
        var \$icon = \$(this).find('i');
        var isOpen = \$sub.is(':visible');

        // Close all open sub-menus
        \$('.sub-menu:visible').slideUp(200);
        \$('.bb-mobile-cat-toggle i').removeClass('rotate-180');

        if (!isOpen) {
            \$sub.slideDown(200);
            \$icon.addClass('rotate-180');
        }
    });
    </script>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/blueberry/catalog/view/template/common/header.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  469 => 319,  462 => 317,  454 => 315,  450 => 313,  439 => 310,  436 => 309,  432 => 308,  425 => 306,  418 => 302,  415 => 301,  413 => 300,  410 => 299,  406 => 298,  374 => 269,  360 => 257,  315 => 210,  309 => 207,  244 => 145,  205 => 115,  202 => 114,  199 => 108,  196 => 102,  185 => 82,  146 => 45,  138 => 36,  132 => 33,  127 => 31,  121 => 28,  117 => 27,  111 => 24,  107 => 23,  103 => 22,  99 => 21,  95 => 20,  91 => 19,  87 => 18,  80 => 15,  74 => 13,  71 => 12,  65 => 10,  63 => 9,  59 => 8,  55 => 7,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html dir=\"{{ direction }}\" lang=\"{{ lang }}\">
<head>
\t<meta charset=\"UTF-8\"/>
\t<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
\t<meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
\t<title>{{ title }}</title>
\t<base href=\"{{ base }}\"/>
\t{% if description %}
\t\t<meta name=\"description\" content=\"{{ description }}\"/>
\t{% endif %}
\t{% if keywords %}
\t\t<meta name=\"keywords\" content=\"{{ keywords }}\"/>
\t{% endif %}
\t<link href=\"{{ base }}extension/blueberry/catalog/view/img/favicon/favicon.png\" rel=\"icon\"/>

\t<!-- My custom styles -->
\t<link rel=\"stylesheet\" href=\"{{ base }}extension/blueberry/catalog/view/stylesheet/assets/css/vendor/remixicon.css\">
\t<link rel=\"stylesheet\" href=\"{{ base }}extension/blueberry/catalog/view/stylesheet/assets/css/vendor/aos.css\">
\t<link rel=\"stylesheet\" href=\"{{ base }}extension/blueberry/catalog/view/stylesheet/assets/css/vendor/swiper-bundle.min.css\">
\t<link rel=\"stylesheet\" href=\"{{ base }}extension/blueberry/catalog/view/stylesheet/assets/css/vendor/owl.carousel.min.css\">
\t<link rel=\"stylesheet\" href=\"{{ base }}extension/blueberry/catalog/view/stylesheet/assets/css/vendor/slick.min.css\">
\t<link rel=\"stylesheet\" href=\"{{ base }}extension/blueberry/catalog/view/stylesheet/assets/css/vendor/animate.min.css\">
\t<link rel=\"stylesheet\" href=\"{{ base }}extension/blueberry/catalog/view/stylesheet/assets/css/vendor/jquery-range-ui.css\">

\t<!-- tailwindcss -->
\t<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/vendor/tailwindcss3.4.5.js\"></script>
\t<!-- <script src=\"{{ base }}extension/blueberry/catalog/view/javascript/common.js\"></script> -->

\t<!-- Main Style -->
\t<link rel=\"stylesheet\" href=\"{{ base }}extension/blueberry/catalog/view/stylesheet/assets/css/style.css\">
\t<!-- Custom Style -->
\t<link rel=\"stylesheet\" href=\"{{ base }}extension/blueberry/catalog/view/stylesheet/assets/css/customstyle.css\">

\t<!-- My Theme JS -->
\t<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/vendor/jquery.min.js\"></script>

</head>
<body>
\t<!-- Loader -->
   {# <div class=\"bb-loader min-w-full w-full h-screen fixed top-[0] left-[0] flex items-center justify-center bg-white/90 z-[45]\">
        <img src=\"extension/blueberry/catalog/view/img/loader.png\" alt=\"loader\" class=\"absolute\">
        <span class=\"loader w-[60px] h-[60px] relative\"></span>
    </div> #}
  <!-- Header -->
    <header class=\"bb-header relative z-[5] border-b-[1px] border-solid border-[#eee]\">
        <div class=\"top-header bg-[#001531] py-[6px] max-[991px]:hidden\">
            <div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
                <div class=\"flex flex-wrap w-full\">
                    <div class=\"w-full px-[12px]\">
                        <div class=\"inner-top-header flex justify-between\">
                            <div class=\"col-left-bar\">
                                <a href=\"tel:08000016267\" class=\"transition-all duration-[0.3s] ease-in-out font-Poppins font-light text-[14px] text-[#fff] leading-[28px] tracking-[0.03rem]\">Call: 16267/08000016267</a>
                            </div>
                            <div class=\"col-right-bar flex\">
                                <div class=\"cols px-[12px]\">
                                    <a href=\"contact\" class=\"transition-all duration-[0.3s] ease-in-out font-Poppins text-[14px] text-[#fff] font-light leading-[28px] tracking-[0.03rem]\">Contact Us</a>
                                </div>
                                <div class=\"cols px-[12px]\">
                                    <div class=\"custom-dropdown relative z-50\">
                                        <a class=\"bb-dropdown-toggle transition-all duration-[0.3s] ease-in-out font-Poppins text-[14px] text-[#fff] relative pr-[15px] font-light leading-[28px] tracking-[0.03rem]\" href=\"#\">Language</a>
                                        <ul class=\"dropdown transition-all duration-[0.3s] ease-in-out min-w-[150px] py-[10px] px-[10px] mt-[25px] absolute z-[16] text-left opacity-[0] invisible left-[0] right-[auto] bg-[#fff] block border-[1px] border-solid border-[#eee] block rounded-[10px]\">
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"javascript:void(0)\" class=\"transition-all duration-[0.3s] ease-in-out text-[13px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">English</a></li>
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"javascript:void(0)\" class=\"transition-all duration-[0.3s] ease-in-out text-[13px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Bangla</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id=\"bottom-header\" class=\"bottom-header py-[10px] bg-white transition-all duration-300 ease-in-out\">
            <div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
                <div class=\"flex flex-wrap w-full\">
                    <div class=\"w-full px-[12px]\">
                        <div class=\"inner-bottom-header flex justify-between max-[767px]:flex-col\">
                            <div class=\"cols bb-logo-detail flex max-[767px]:justify-between\">
                                <!-- Header Logo Start -->
                                <div class=\"header-logo flex items-center max-[575px]:justify-center\">
                                    <a href=\"{{ base }}\">
                                        <img src=\"extension/blueberry/catalog/view/img/logo/logo-white.png\" alt=\"logo\" class=\"light w-[200px] max-[991px]:w-[120px] block\">
                                        <img src=\"extension/blueberry/catalog/view/img/logo/logo.png\" alt=\"logo\" class=\"dark w-[100px] max-[991px]:w-[70px] hidden\">
                                    </a>
                                </div>
                                <!-- Header Logo End -->
                               
                                <div class=\"d-flex items-center hidden max-[767px]:flex max-[767px]:ml-[20px]\">
                                    {# <div class=\"custom-dropdown relative z-[5] ml-[30px] max-[1199px]:ml-[20px]\">
                                        <a class=\"bb-dropdown-toggle transition-all duration-[0.3s] ease-in-out font-Poppins text-[12px] text-[#3d4750] relative pr-[15px] font-light leading-[28px] tracking-[0.03rem] font-medium\" href=\"#\">Support</a>
                                        <ul class=\"dropdown transition-all duration-[0.3s] ease-in-out min-w-[250px] py-[10px] px-[10px] mt-[25px] absolute z-[16] text-right opacity-[0] invisible !left-auto !right-[0] bg-[#fff] block border-[1px] border-solid border-[#eee] block rounded-[10px]\" style=\"left:auto !important; right:0 !important; text-align: end !important;\">
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"tel:08000016267\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">16267/08000016267</a></li>
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"sales-outlet\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Store Locator </a></li>
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"plaza-list\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Sales Outlets</a></li>
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"sales-outlet\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Customer Care</a></li>
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"service-request\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Service Request </a></li>
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"csm-status\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Service Status </a></li>
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"about-product-registration\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">About Product Registration </a></li> 
                                        </ul>
                                    </div> #}

                                     {# <a href=\"javascript:void(0)\" class=\"bb-sidebar-toggle bb-category-toggle hidden max-[991px]:flex max-[991px]:items-center max-[991px]:ml-[20px] max-[991px]:border-[1px] max-[991px]:border-solid max-[991px]:border-[#eee] max-[991px]:w-[40px] max-[991px]:h-[40px] max-[991px]:rounded-[15px] justify-center transition-all duration-[0.3s] ease-in-out font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\">
                                        <svg class=\"svg-icon h-[30px] w-[30px] max-[991px]:w-[22px] max-[991px]:h-[22px]\" viewBox=\"0 0 1024 1024\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\">
                                            <path class=\"fill-[#6c7fd8]\" d=\"M384 928H192a96 96 0 0 1-96-96V640a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM192 608a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V640a32 32 0 0 0-32-32H192zM784 928H640a96 96 0 0 1-96-96V640a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v144a32 32 0 0 1-64 0V640a32 32 0 0 0-32-32H640a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h144a32 32 0 0 1 0 64zM384 480H192a96 96 0 0 1-96-96V192a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM192 160a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32H192zM832 480H640a96 96 0 0 1-96-96V192a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM640 160a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32H640z\" />
                                        </svg>
                                    </a> #}

                                    {# <a href=\"javascript:void(0)\" class=\"bb-toggle-menu hidden max-[991px]:flex max-[991px]:ml-[20px]\">
                                        <div class=\"header-icon\">
                                            <i class=\"ri-menu-3-fill text-[22px] text-[#6c7fd8]\"></i>
                                        </div>
                                    </a> #}
                                    <!-- Compare -->
                                    <a href=\"{{ compare }}\" id=\"compare-header-mobile\" class=\"relative mr-5 {% if compare_total > 0 %}inline-flex{% else %}hidden{% endif %}\">
                                        <svg xmlns=\"http://www.w3.org/2000/svg\"
                                            viewBox=\"0 0 24 24\"
                                            width=\"24\"
                                            height=\"24\"
                                            fill=\"none\"
                                            stroke=\"currentColor\"
                                            stroke-width=\"2\"
                                            stroke-linecap=\"round\"
                                            stroke-linejoin=\"round\">
                                            <circle cx=\"6\" cy=\"5\" r=\"2\"/>
                                            <circle cx=\"18\" cy=\"19\" r=\"2\"/>
                                            <path d=\"M6 7v12h8\"/>
                                            <path d=\"M14 19l-2-2\"/>
                                            <path d=\"M14 19l-2 2\"/>
                                            <path d=\"M18 17V5H10\"/>
                                            <path d=\"M10 5l2-2\"/>
                                            <path d=\"M10 5l2 2\"/>
                                        </svg>
                                        <span id=\"compare-header-total\"
                                            class=\"absolute -top-[6px] -right-[8px]
                                                w-[16px] h-[16px]
                                                rounded-full
                                                bg-[#FF1E1E]
                                                text-white
                                                text-[12px]
                                                font-bold
                                                flex items-center justify-center
                                                leading-none
                                                border border-white\">
                                            {{ compare_total }}
                                        </span>
                                    </a>
                                    <!-- Language -->
                                    <div class=\"custom-dropdown relative mr-5\">
                                        <a class=\"bb-dropdown-toggle flex gap-2 items-center transition-all duration-[0.3s] ease-in-out font-Poppins text-[18px] text-[#3d4750] relative pr-[15px] font-light leading-[28px] tracking-[0.03rem] font-medium\" href=\"#\">
                                            <svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 60 60\" width=\"20\" height=\"20\">
                                            <defs>
                                                <clipPath id=\"circle\">
                                                <circle cx=\"30\" cy=\"30\" r=\"30\"/>
                                                </clipPath>
                                            </defs>
                                            <g clip-path=\"url(#circle)\">
                                                <rect width=\"60\" height=\"60\" fill=\"#012169\"/>
                                                <path d=\"M0 0L60 60M60 0L0 60\" stroke=\"#FFF\" stroke-width=\"12\"/>
                                                <path d=\"M0 0L60 60M60 0L0 60\" stroke=\"#C8102E\" stroke-width=\"6\"/>
                                                <rect x=\"24\" width=\"12\" height=\"60\" fill=\"#FFF\"/>
                                                <rect y=\"24\" width=\"60\" height=\"12\" fill=\"#FFF\"/>
                                                <rect x=\"27\" width=\"6\" height=\"60\" fill=\"#C8102E\"/>
                                                <rect y=\"27\" width=\"60\" height=\"6\" fill=\"#C8102E\"/>
                                            </g>
                                            </svg> EN
                                        </a>
                                        <ul class=\"dropdown transition-all duration-[0.3s] ease-in-out min-w-[250px] py-[10px] px-[10px] mt-[25px] absolute z-[16] text-right opacity-[0] invisible !left-auto !right-[0] bg-[#fff] block border-[1px] border-solid border-[#eee] block rounded-[10px]\" style=\"left:auto !important; right:0 !important; text-align: end !important;\">
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"> <a href=\"#\"
                                            class=\"!flex items-center justify-end gap-2 px-4 py-2 text-[14px] text-[#686e7d\">
                                                <span>EN</span>
                                                <svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 60 60\" width=\"20\" height=\"20\">
                                                    <defs>
                                                        <clipPath id=\"uk-flag2\">
                                                            <circle cx=\"30\" cy=\"30\" r=\"30\"/>
                                                        </clipPath>
                                                    </defs>
                                                    <g clip-path=\"url(#uk-flag2)\">
                                                        <rect width=\"60\" height=\"60\" fill=\"#012169\"/>
                                                        <path d=\"M0 0L60 60M60 0L0 60\" stroke=\"#FFF\" stroke-width=\"12\"/>
                                                        <path d=\"M0 0L60 60M60 0L0 60\" stroke=\"#C8102E\" stroke-width=\"6\"/>
                                                        <rect x=\"24\" width=\"12\" height=\"60\" fill=\"#FFF\"/>
                                                        <rect y=\"24\" width=\"60\" height=\"12\" fill=\"#FFF\"/>
                                                        <rect x=\"27\" width=\"6\" height=\"60\" fill=\"#C8102E\"/>
                                                        <rect y=\"27\" width=\"60\" height=\"6\" fill=\"#C8102E\"/>
                                                    </g>
                                                </svg>
                                            </a></li>
                                            <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"#\"
                                            class=\"!flex items-center justify-end gap-2 px-4 py-2 text-[14px] text-[#686e7d]\">
                                            <span>BN</span>
                                            <svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 64 64\" width=\"20\" height=\"20\">
                                                <circle cx=\"32\" cy=\"32\" r=\"32\" fill=\"#006A4E\"/>
                                                <circle cx=\"32\" cy=\"32\" r=\"14\" fill=\"#F42A41\"/>
                                            </svg>
                                        </a></li>
                                            
                                    </div>
                                    <!-- Search Icon -->
                                    <a href=\"javascript:void(0)\" id=\"mobile-search-toggle\">
                                        <i class=\"ri-search-line text-[26px] text-[#6c7fd8]\"></i>
                                    </a>
                                    
                                </div>
                            </div>
                            <div id=\"mobile-search-wrapper\" style=\"display:none;\">
                                {{ search }}
                            </div>
                            <div class=\"cols flex justify-center max-[767px]:hidden\">
                                {{ search }}
                            </div>
                            <div class=\"cols bb-icons flex justify-center\">
                                <div class=\"bb-flex-justify max-[575px]:flex max-[575px]:justify-between\">
                                    <div class=\"bb-header-buttons h-full flex justify-end items-center\">
                                        <div class=\"bb-acc-drop relative\">
                                            <a href=\"about\" class=\"bb-header-btn bb-header-user dropdown-toggle bb-user-toggle transition-all duration-[0.3s] ease-in-out relative flex w-[auto] items-center whitespace-nowrap ml-[30px] max-[1199px]:ml-[20px] max-[767px]:ml-[0]\" title=\"Account\">
                                                <div class=\"bb-btn-desc flex flex-col ml-[10px] max-[1199px]:hidden\">
                                                    <span class=\"bb-btn-title font-Poppins transition-all duration-[0.3s] ease-in-out text-[12px] leading-[1] text-[#3d4750] mb-[4px] tracking-[0.6px] capitalize font-medium whitespace-nowrap\">About Us</span>
                                                </div>
                                            </a>
                                        </div>
                                        <a href=\"blog\" class=\"bb-header-btn bb-wish-toggle transition-all duration-[0.3s] ease-in-out relative flex w-[auto] items-center ml-[30px] max-[1199px]:ml-[20px]\" title=\"Wishlist\">
                                            <div class=\"bb-btn-desc flex flex-col ml-[10px] max-[1199px]:hidden\">
                                                <span class=\"bb-btn-title font-Poppins transition-all duration-[0.3s] ease-in-out text-[12px] leading-[1] text-[#3d4750] mb-[4px] tracking-[0.6px] capitalize font-medium whitespace-nowrap\">Blog</span>
                                            </div>
                                        </a>
                                         <div class=\"custom-dropdown relative z-[5] ml-[30px] max-[1199px]:ml-[20px] hidden min-[991px]:flex\">
                                            <a class=\"bb-dropdown-toggle transition-all duration-[0.3s] ease-in-out font-Poppins text-[12px] text-[#3d4750] relative pr-[15px] font-light leading-[28px] tracking-[0.03rem] font-medium\" href=\"#\">Support</a>
                                            <ul class=\"dropdown transition-all duration-[0.3s] ease-in-out min-w-[250px] py-[10px] px-[10px] mt-[25px] absolute z-[16] text-right opacity-[0] invisible !left-auto !right-[0] bg-[#fff] block border-[1px] border-solid border-[#eee] block rounded-[10px]\" style=\"left:auto !important; right:0 !important; text-align: end !important; margin-top: 50px !important;\">
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"tel:08000016267\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">16267/08000016267</a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"sales-outlet\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Store Locator </a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"plaza-list\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Sales Outlets </a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"sales-outlet\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Customer Care</a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"service-request\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Service Request </a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"csm-status\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">Service Status </a></li>
                                                <li class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\"><a href=\"about-product-registration\" class=\"transition-all duration-[0.3s] ease-in-out text-[12px] text-[#686e7d] hover:text-[#6c7fd8] font-normal font-Poppins py-[12px] block leading-[28px] tracking-[0.03rem]\">About Product Registration </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class=\"bb-main-menu-desk bg-[#fff] py-[5px] border-t-[1px] border-solid border-[#eee] max-[991px]:hidden\">
            <div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
                <div class=\"flex flex-wrap w-full\">
                    <div class=\"w-full px-[12px]\">
                        <div class=\"bb-inner-menu-desk flex max-[1199px]:relative max-[991px]:justify-between h-[45px]\">
                            {# <a href=\"javascript:void(0)\" class=\"bb-header-btn bb-sidebar-toggle bb-category-toggle transition-all duration-[0.3s] ease-in-out h-[45px] w-[45px] mr-[30px] p-[8px] flex items-center justify-center bg-[#fff] border-[1px] border-solid border-[#eee] rounded-[10px] relative max-[767px]:m-[0] max-[575px]:hidden\">
                                <svg class=\"svg-icon w-[25px] h-[25px]\" viewBox=\"0 0 1024 1024\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\">
                                    <path class=\"fill-[#6c7fd8]\" d=\"M384 928H192a96 96 0 0 1-96-96V640a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM192 608a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V640a32 32 0 0 0-32-32H192zM784 928H640a96 96 0 0 1-96-96V640a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v144a32 32 0 0 1-64 0V640a32 32 0 0 0-32-32H640a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h144a32 32 0 0 1 0 64zM384 480H192a96 96 0 0 1-96-96V192a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM192 160a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32H192zM832 480H640a96 96 0 0 1-96-96V192a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM640 160a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32H640z\" />
                                </svg>
                            </a> #}
                            <button class=\"navbar-toggler shadow-none hidden\" type=\"button\" data-bs-toggle=\"collapse\"
                                data-bs-target=\"#navbarSupportedContent\" aria-controls=\"navbarSupportedContent\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
                                <i class=\"ri-menu-2-line\"></i>
                            </button>
                            <div class=\"bb-main-menu relative flex flex-[auto] justify-start max-[991px]:hidden\" id=\"navbarSupportedContent\">
                                <ul class=\"navbar-nav flex flex-wrap flex-row \">
                                    <li class=\"nav-item flex items-center font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem] mr-[35px]\">
                                        <a class=\"nav-link p-[0] font-Poppins leading-[28px] text-[15px] font-medium text-[#3d4750] tracking-[0.03rem] block\" href=\"index.php\">Home</a>
                                    </li>
                                    <li class=\"nav-item bb-main-dropdown flex items-center mr-[45px]\">
                                        <a class=\"nav-link bb-dropdown-item font-Poppins relative p-[0] leading-[28px] text-[15px] font-medium text-[#3d4750] block tracking-[0.03rem]\" href=\"javascript:void(0)\">Categories</a>
                                        <ul class=\"mega-menu min-w-full transition-all duration-[0.3s] ease-in-out mt-[25px] pl-[30px] absolute top-[40px] z-[16] text-left opacity-[0] invisible left-[0] right-[auto] bg-[#fff] border-[1px] border-solid border-[#eee] flex flex-col rounded-[10px]\">
                                            {{menu}}
                                        </ul>
                                    </li>
                                    <li class=\"nav-item flex items-center mr-[45px]\">
                                        <a class=\"nav-link font-Poppins  p-[0] leading-[28px] text-[15px] font-medium tracking-[0.03rem] text-[#3d4750] flex\" href=\"https://waltonplaza.com.bd\" target=\"_blank\">
                                            Walton Plaza
                                        </a>
                                    </li>
                                    <li class=\"nav-item flex items-center\">
                                        <a class=\"nav-link font-Poppins  p-[0] leading-[28px] text-[15px] font-medium tracking-[0.03rem] text-[#3d4750] flex\" href=\"\">
                                            How to & Tips
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class=\"bb-mobile-menu-overlay fixed inset-0 bg-black/80 z-[16]\" style=\"display:none;\"></div>
        <div id=\"bb-mobile-menu\" class=\"bb-mobile-menu transition-all duration-[0.3s] ease-in-out w-[340px] h-[calc(100vh-100px)] pt-[15px] px-[20px] pb-[20px] fixed top-[60px] right-[auto] left-[0] bg-[#fff] translate-x-[-100%] flex flex-col z-[40] overflow-auto max-[480px]:w-[300px]\">
            <div class=\"bb-menu-title w-full pb-[10px] flex flex-wrap justify-between\">
                <span class=\"menu_title font-Poppins flex items-center text-[16px] text-[#3d4750] font-semibold leading-[26px] tracking-[0.02rem]\">All Categories</span>
                <button type=\"button\" class=\"bb-close-common-btn bb-close-menu transition-all duration-[0.3s] ease-in-out w-[25px] h-[25px] absolute top-[15px] right-[-0px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>
            </div>
            <div class=\"bb-menu-inner\">
                <div class=\"bb-menu-content !mb-30\">
                    <ul>
                        {% for category in mobile_categories %}
                        <li class=\"relative\">
                            {% if category.children %}
                            <a href=\"javascript:void(0)\" class=\"bb-mobile-cat-toggle transition-all duration-[0.3s] ease-in-out mb-[12px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[28px] tracking-[0.03rem] flex justify-between items-center\">
                                {{ category.name }}
                            </a>
                            <ul class=\"sub-menu w-full min-w-[auto] p-[0] mb-[10px] static hidden opacity-[1]\">
                                <li class=\"relative\">
                                    <a href=\"{{ category.href }}\" class=\"font-Poppins leading-[28px] tracking-[0.03rem] transition-all duration-[0.3s] ease-in-out font-normal pl-[30px] text-[14px] text-[#6c7fd8] mb-[0] capitalize block py-[12px]\">All {{ category.name }}</a>
                                </li>
                                {% for child in category.children %}
                                <li class=\"relative\">
                                    <a href=\"{{ child.href }}\" class=\"font-Poppins leading-[28px] tracking-[0.03rem] transition-all duration-[0.3s] ease-in-out font-normal pl-[30px] text-[14px] text-[#777] mb-[0] capitalize block py-[12px]\">{{ child.name }}</a>
                                </li>
                                {% endfor %}
                            </ul>
                            {% else %}
                            <a href=\"{{ category.href }}\" class=\"transition-all duration-[0.3s] ease-in-out mb-[12px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[28px] tracking-[0.03rem]\">{{ category.name }}</a>
                            {% endif %}
                        </li>
                        {% endfor %}
                    </ul>
                </div>
            </div>
        </div>
    </header>
    <script>
    \$(document).on('click', '.bb-mobile-cat-toggle', function () {
        var \$li = \$(this).closest('li');
        var \$sub = \$li.find('.sub-menu');
        var \$icon = \$(this).find('i');
        var isOpen = \$sub.is(':visible');

        // Close all open sub-menus
        \$('.sub-menu:visible').slideUp(200);
        \$('.bb-mobile-cat-toggle i').removeClass('rotate-180');

        if (!isOpen) {
            \$sub.slideDown(200);
            \$icon.addClass('rotate-180');
        }
    });
    </script>

", "extension/blueberry/catalog/view/template/common/header.twig", "C:\\xampp\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\common\\header.twig");
    }
}
