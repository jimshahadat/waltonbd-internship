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

/* extension/blueberry/catalog/view/template/common/footer.twig */
class __TwigTemplate_6d15ce1e8860e73eb6ea578c9a230e7b01a26ef869754a648b1e1bc7ec5a3187 extends Template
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
        yield "<!-- Footer -->
<div class=\"footer-top-logo mt-[10px] max-[1199px]:mt-[15px]\">
\t<img src=\"";
        // line 3
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/logo/footer-top-logo.png\" alt=\"footer top logo\" class=\"w-full\">
</div>
<footer class=\"bb-footer bg-[#002453] text-[#fff]\">
\t<div class=\"footer-container\">
\t\t<div class=\"footer-top py-[20px] max-[1199px]:py-[15px]\">
\t\t\t<div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
\t\t\t\t<div class=\"flex flex-wrap w-full max-[991px]:mb-[-30px]\" data-aos=\"fade-up\" data-aos-duration=\"1000\" data-aos-delay=\"200\">
\t\t\t\t\t<div class=\"min-[992px]:w-[42%] min-[768px]:w-[50%] max-[767px]:w-full w-full px-[12px] bb-footer-toggle bb-footer-info\">
\t\t\t\t\t\t<div class=\"bb-footer-widget\">
\t\t\t\t\t\t\t<h4 class=\"bb-footer-heading font-quicksand leading-[1.2] text-[18px] font-bold tracking-[0] relative block w-full pb-[15px] capitalize max-[991px]:text-[14px]\">Who We Are</h4>
\t\t\t\t\t\t\t<div class=\"bb-footer-links bb-footer-dropdown hidden max-[991px]:mb-[35px]\">
\t\t\t\t\t\t\t\t<ul class=\"align-items-center\">
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"";
        // line 16
        yield ($context["base"] ?? null);
        yield "\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tHome
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"about\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tAbout
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"Message-from-Chairman\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tMessage from Chairman
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"Global-Operation\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tGlobal Operation
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"certificates\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tCertificates
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"accreditation\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tAccreditation
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t\t<div class=\"min-[992px]:w-[20%] min-[768px]:w-[50%] max-[767px]:w-full w-full px-[12px] bb-footer-toggle bb-footer-info\">
\t\t\t\t\t\t<div class=\"bb-footer-widget\">
\t\t\t\t\t\t\t<h4 class=\"bb-footer-heading font-quicksand leading-[1.2] text-[18px] font-bold tracking-[0] relative block w-full pb-[15px] capitalize max-[991px]:text-[14px]\">How we can help you?</h4>
\t\t\t\t\t\t\t<div class=\"bb-footer-links bb-footer-dropdown hidden max-[991px]:mb-[35px]\">
\t\t\t\t\t\t\t\t<ul class=\"align-items-center\">
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Contact Us</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Sales Outlet</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Store Locator</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Customer Care</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">About Product Registration</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t\t";
        // line 115
        yield "\t\t\t\t\t<div class=\"min-[992px]:w-[38%] max-[767px]:w-full w-full bb-footer-toggle bb-footer-contact\">
\t\t\t\t\t\t<div class=\"w-full px-[12px] bb-footer-toggle bb-footer-cont-social lg:text-right lg:items-end lg:flex lg:flex-col\">
\t\t\t\t\t\t\t<!-- Support -->
\t\t\t\t\t\t\t<div class=\"bb-footer-contact mb-[0px] lg:mb-[30px] w-full\">
\t\t\t\t\t\t\t\t<div class=\"bb-footer-widget\">
\t\t\t\t\t\t\t\t\t<h4 class=\"bb-footer-heading font-quicksand leading-[1.2] text-[18px] font-bold tracking-[0] relative block w-full pb-[15px] capitalize max-[991px]:text-[14px]\">
\t\t\t\t\t\t\t\t\t\tSupport
\t\t\t\t\t\t\t\t\t</h4>

\t\t\t\t\t\t\t\t\t<div class=\"bb-footer-links bb-footer-dropdown hidden max-[991px]:mb-[35px]\">
\t\t\t\t\t\t\t\t\t\t<ul class=\"align-items-center lg:items-end lg:flex lg:flex-col\">
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link bb-foo-call flex justify-start lg:justify-end max-[991px]:mb-[15px] mb-[16px] w-full\">
\t\t\t\t\t\t\t\t\t\t\t\t<!-- <span class=\"w-[25px] basis-auto grow-0 shrink-0\">
\t\t\t\t\t\t\t\t\t\t\t\t<i class=\"ri-whatsapp-line leading-[0] text-[18px] text-[#6c7fd8]\"></i>
\t\t\t\t\t\t\t\t\t\t\t\t</span> -->
\t\t\t\t\t\t\t\t\t\t\t\t<a
\t\t\t\t\t\t\t\t\t\t\t\t\t\thref=\"tel:08000016267\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"transition-all duration-[0.3s] ease-in-out font-Poppins text-[14px] leading-[20px] inline-block relative break-all tracking-[0] font-normal max-[1399px]:text-[15px] max-[1199px]:text-[14px] text-start lg:text-right lg:ml-auto\"
\t\t\t\t\t\t\t\t\t\t\t\t>
\t\t\t\t\t\t\t\t\t\t\t\t\t16267/08000016267
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"w-full px-[12px] bb-footer-toggle bb-footer-cont-social-share lg:text-right lg:items-end lg:flex lg:flex-col\">
\t\t\t\t\t\t\t<!-- Follow Walton -->
\t\t\t\t\t\t\t<div class=\"bb-footer-social w-full\">
\t\t\t\t\t\t\t\t<div class=\"bb-footer-widget\">
\t\t\t\t\t\t\t\t\t<h4 class=\"bb-footer-heading font-quicksand leading-[1.2] text-[18px] font-bold tracking-[0] relative block w-full pb-[15px] capitalize max-[991px]:text-[14px]\">
\t\t\t\t\t\t\t\t\t\tFOLLOW WALTON
\t\t\t\t\t\t\t\t\t</h4>

\t\t\t\t\t\t\t\t\t<div class=\"bb-footer-links bb-footer-dropdown hidden max-[991px]:mb-[35px]\">
\t\t\t\t\t\t\t\t\t\t<ul class=\"align-items-center flex flex-wrap items-center lg:justify-end\">
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.facebook.com/Waltonbd\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 154
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/fb.png\" alt=\"Facebook\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"https://x.com/WaltonBD_\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 159
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/twitter.png\" alt=\"Twitter\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.youtube.com/user/WaltonHil\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 164
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/youtube.png\" alt=\"YouTube\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.instagram.com/walton.refrigerator/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 169
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/instagram.png\" alt=\"Instagram\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"linkedin.com/company/walon-group/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 174
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/linkedin.png\" alt=\"LinkedIn\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.pinterest.com/waltongroupBD/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 179
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/printerest.png\" alt=\"Pinterest\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t\t<div class=\"footer-bottom py-[10px] border-t-[1px] border-solid border-[#001531] max-[991px]:py-[15px]\">
\t\t\t<div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
\t\t\t\t<div class=\"flex flex-wrap w-full\">
\t\t\t\t\t<div class=\"bb-bottom-info w-full max-[991px]:flex-col px-[12px]\">
\t\t\t\t\t\t<div class=\"footer-copy max-[991px]:mb-[15px]\">
\t\t\t\t\t\t\t<div class=\"footer-bottom-copy max-[991px]:text-center\">
\t\t\t\t\t\t\t\t<div class=\"bb-copy text-[13px] tracking-[1px] text-center font-normal leading-[2]\">Copyright © <span class=\"text-[13px] tracking-[1px] text-center font-normal\" id=\"copyright_year\"></span> and all rights reserved by -
\t\t\t\t\t\t\t\t\tAll Sister Concerns of WALTON Group
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</footer>

<!-- Common Modal  -->
<div id=\"modalCommon\" class=\"fixed inset-0 hidden items-center justify-center bg-black/50 z-50\">
\t<div class=\"relative w-[575px] rounded-xl bg-white p-5\">
\t<button id=\"closeModal\" type=\"button\" class=\"bb-close-modal transition-all duration-[0.3s] ease-in-out w-[16px] h-[20px] absolute top-[-1px] right-[17px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>
\t\t<div id=\"modalMessage\" class=\"mt-2\"></div>
\t</div>
</div>
<!-- Back to top  -->
<a href=\"#Top\" class=\"back-to-top result-placeholder transition-all duration-[0.3s] ease-in-out w-[38px] h-[38px] hidden fixed right-[15px] bottom-[15px] z-[10] rounded-[20px] cursor-pointer bg-[#fff] text-[#6c7fd8] border-[1px] border-solid border-[#6c7fd8] text-center text-[22px] leading-[1.6]\">
\t<i class=\"ri-arrow-up-line text-[20px]\"></i>
\t<div class=\"back-to-top-wrap active-progress\">
\t\t<svg viewBox=\"-1 -1 102 102\" class=\"w-[36px] h-[36px] fixed right-[16px] bottom-[16px]\">
\t\t\t<path d=\"M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98\" class=\"fill-transparent stroke-[5px] stroke-[#6c7fd8]\"></path>
\t\t</svg>
\t</div>
</a>
<!-- </div> -->


<!-- My Theme JS -->
<!-- Plugins -->
<script src=\"";
        // line 230
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/vendor/jquery.zoom.min.js\"></script>
<script src=\"";
        // line 231
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/vendor/aos.js\"></script>
<script src=\"";
        // line 232
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/vendor/swiper-bundle.min.js\"></script>
<script src=\"";
        // line 233
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/vendor/smoothscroll.min.js\"></script>
<!-- <script src=\"";
        // line 234
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/vendor/countdownTimer.js\"></script> -->
<script src=\"";
        // line 235
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/vendor/owl.carousel.min.js\"></script>
<script src=\"";
        // line 236
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/vendor/slick.min.js\"></script>
<script src=\"";
        // line 237
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/vendor/jquery-range-ui.min.js\"></script>

<!-- main-js -->
<script src=\"";
        // line 240
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/common.js\"></script>
<script src=\"";
        // line 241
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/main.js\"></script>
<script src=\"";
        // line 242
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/custom.js\"></script>
<script src=\"";
        // line 243
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/javascript/quickview.js\"></script>
    <div class=\"bottom-navigation\">
        <nav class=\"fixed bottom-0 left-0 right-0 z-[9999] bg-[#05207D] border-t border-gray-100 shadow-[0_-8px_25px_rgba(0,0,0,.08)] lg:hidden\">
            <div class=\"grid grid-cols-4 h-[60px]\">
                <a href=\"";
        // line 247
        yield ($context["base"] ?? null);
        yield "\" class=\"group flex flex-col items-center justify-center\">
                    <div
                        class=\"flex items-center justify-center text-[#fff]\">
                        <svg xmlns=\"http://www.w3.org/2000/svg\"
                            width=\"22\"
                            height=\"22\"
                            viewBox=\"0 0 24 24\"
                            fill=\"currentColor\">
                            <path d=\"M12 3.2L3 10.7V20a1 1 0 0 0 1 1h5v-6a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v6h5a1 1 0 0 0 1-1v-9.3L12 3.2z\"/>
                        </svg>
                    </div>
                    <span class=\"mt-1 text-[12px] font-medium text-[#fff]\">
                        Home
                    </span>
                </a>

                <a href=\"javascript:void(0)\" class=\"group flex flex-col items-center justify-center bb-toggle-menu\">
                    <div
                        class=\"text-white flex items-center justify-center\">
                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"22\" height=\"22\" viewBox=\"0 0 24 24\" fill=\"currentColor\">
                            <path d=\"M3 3h7v7H3V3zm11 0h7v7h-7V3zM3 14h7v7H3v-7zm11 0h7v7h-7v-7z\"/>
                        </svg>
                    </div>
                    <span class=\"mt-1 text-[12px] font-medium text-[#fff]\">
                        Category
                    </span>
                </a>

                <a href=\"https://waltonplaza.com.bd\" target=\"_blank\" class=\"group flex flex-col items-center justify-center\">
                    <div
                        class=\"flex items-center justify-center text-[#fff]\">
                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"22\" height=\"22\" viewBox=\"0 0 24 24\" fill=\"currentColor\">
                        <path d=\"M3 4h2l2.2 10.2A2 2 0 0 0 9.2 16H18a2 2 0 0 0 1.9-1.4L22 7H7.1L6.7 5H3V4zm7 15a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm10 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z\"/>
                        </svg>
                    </div>
                    <span class=\"mt-1 text-[12px] font-medium text-[#fff]\">
                        Shop
                    </span>
                </a>

                <a href=\"javascript:void(0)\" class=\"group flex flex-col items-center justify-center bb-toggle-support-menu\">
                    <div
                        class=\"flex items-center justify-center text-[#fff]\">
                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"22\" height=\"22\" viewBox=\"0 0 24 24\" fill=\"currentColor\">
                            <path d=\"M12 3a7 7 0 0 0-7 7v4a2 2 0 0 0 2 2h1v-5h8v5h1a2 2 0 0 0 2-2v-4a7 7 0 0 0-7-7zm-3 8V9h2v2H9zm4 0V9h2v2h-2zm-1 8c-1.7 0-3-1.3-3-3h2a1 1 0 1 0 2 0h2c0 1.7-1.3 3-3 3zm8-9v4h1a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-1zm-16 0H3a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h1v-4z\"/>
                        </svg>
                    </div>
                    <span class=\"mt-1 text-[12px] font-medium text-[#fff]\">
                        Explore
                    </span>
                </a>

            </div>

        </nav>
        <div id=\"bb-support-menu\" class=\"fixed top-0 right-0 z-[77]  mt-[60px] w-[340px] max-[480px]:w-[300px] h-full bg-white translate-x-full transition-transform duration-300 overflow-auto\">

            <div class=\"flex items-center justify-between p-5 border-b\">
                <h3 class=\"text-lg font-semibold\">Explore</h3>
\t\t\t\t<button type=\"button\" class=\"bb-close-common-btn bb-close-support transition-all duration-[0.3s] ease-in-out w-[25px] h-[25px] absolute top-[15px] right-[-0px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>
                ";
        // line 310
        yield "            </div>

            <div class=\"bb-menu-inner p-3\">
                <div class=\"bb-menu-content pb-12\">
                    <ul>
                        <li class=\"relative\">
                            <a href=\"about\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">About</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"Message-from-Chairman\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Message from Chairman</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"Global-Operation\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Global Operations</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"awards\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Awards</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"accreditation\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Accreditation</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"documentary\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Documentary</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"contact\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Contact Us</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"sales-outlet\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Store Locator</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"https://waltonplaza.com.bd/plaza-list\" target=\"_blank\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Sales Outlet</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"sales-outlet\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Customer Care</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"service-request\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Service Request</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"csm-status\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Service Status</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"sabout-product-registration\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Product Registration</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"https://blog.waltonbd.com\" target=\"_blank\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Blog</a>
                        </li>
                    </ul>
                </div>
                <div class=\"header-res-lan-curr\">
                    <!-- Social Start -->
                    <div class=\"header-res-social mt-[30px]\">
                        <div class=\"header-top-social\">
                            <ul class=\"flex flex-row justify-center mb-[0]\">
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center mr-[.5rem]\">
                                    <a href=\"https://www.facebook.com/Waltonbd\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                        <img src=\"";
        // line 366
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/fb.png\" alt=\"Facebook\" />
                                            </a>
                                </li>
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center mr-[.5rem]\">
                                    <a href=\"https://x.com/WaltonBD_\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                            <img src=\"";
        // line 371
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/twitter.png\" alt=\"Twitter\" />
                                            </a>
                                </li>
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center mr-[.5rem]\">
                                    <a href=\"https://www.youtube.com/user/WaltonHil\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                        <img src=\"";
        // line 376
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/youtube.png\" alt=\"YouTube\" />
                                    </a>
                                </li>
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center mr-[.5rem]\">
                                    <a href=\"https://www.instagram.com/walton.refrigerator/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                        <img src=\"";
        // line 381
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/instagram.png\" alt=\"Instagram\" />
                                    </a>
                                </li>
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center mr-[.5rem]\">
                                    <a href=\"https://www.linkedin.com/company/walton-group/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                        <img src=\"";
        // line 386
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/linkedin.png\" alt=\"LinkedIn\" />
                                    </a>
                                </li>
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center\">
                                    <a href=\"https://www.pinterest.com/waltongroupBD/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                        <img src=\"";
        // line 391
        yield ($context["base"] ?? null);
        yield "extension/blueberry/catalog/view/img/social-media/printerest.png\" alt=\"Pinterest\" />
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Social End -->
                </div>
            </div>

        </div>
    </div>
</body>
</html>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/blueberry/catalog/view/template/common/footer.twig";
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
        return array (  477 => 391,  469 => 386,  461 => 381,  453 => 376,  445 => 371,  437 => 366,  379 => 310,  316 => 247,  309 => 243,  305 => 242,  301 => 241,  297 => 240,  291 => 237,  287 => 236,  283 => 235,  279 => 234,  275 => 233,  271 => 232,  267 => 231,  263 => 230,  209 => 179,  201 => 174,  193 => 169,  185 => 164,  177 => 159,  169 => 154,  128 => 115,  62 => 16,  46 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!-- Footer -->
<div class=\"footer-top-logo mt-[10px] max-[1199px]:mt-[15px]\">
\t<img src=\"{{ base }}extension/blueberry/catalog/view/img/logo/footer-top-logo.png\" alt=\"footer top logo\" class=\"w-full\">
</div>
<footer class=\"bb-footer bg-[#002453] text-[#fff]\">
\t<div class=\"footer-container\">
\t\t<div class=\"footer-top py-[20px] max-[1199px]:py-[15px]\">
\t\t\t<div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
\t\t\t\t<div class=\"flex flex-wrap w-full max-[991px]:mb-[-30px]\" data-aos=\"fade-up\" data-aos-duration=\"1000\" data-aos-delay=\"200\">
\t\t\t\t\t<div class=\"min-[992px]:w-[42%] min-[768px]:w-[50%] max-[767px]:w-full w-full px-[12px] bb-footer-toggle bb-footer-info\">
\t\t\t\t\t\t<div class=\"bb-footer-widget\">
\t\t\t\t\t\t\t<h4 class=\"bb-footer-heading font-quicksand leading-[1.2] text-[18px] font-bold tracking-[0] relative block w-full pb-[15px] capitalize max-[991px]:text-[14px]\">Who We Are</h4>
\t\t\t\t\t\t\t<div class=\"bb-footer-links bb-footer-dropdown hidden max-[991px]:mb-[35px]\">
\t\t\t\t\t\t\t\t<ul class=\"align-items-center\">
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"{{ base }}\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tHome
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"about\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tAbout
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"Message-from-Chairman\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tMessage from Chairman
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"Global-Operation\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tGlobal Operation
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"certificates\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tCertificates
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"accreditation\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">
\t\t\t\t\t\t\t\t\t\t\tAccreditation
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t\t<div class=\"min-[992px]:w-[20%] min-[768px]:w-[50%] max-[767px]:w-full w-full px-[12px] bb-footer-toggle bb-footer-info\">
\t\t\t\t\t\t<div class=\"bb-footer-widget\">
\t\t\t\t\t\t\t<h4 class=\"bb-footer-heading font-quicksand leading-[1.2] text-[18px] font-bold tracking-[0] relative block w-full pb-[15px] capitalize max-[991px]:text-[14px]\">How we can help you?</h4>
\t\t\t\t\t\t\t<div class=\"bb-footer-links bb-footer-dropdown hidden max-[991px]:mb-[35px]\">
\t\t\t\t\t\t\t\t<ul class=\"align-items-center\">
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Contact Us</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Sales Outlet</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Store Locator</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Customer Care</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">About Product Registration</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t\t{# <div class=\"min-[992px]:w-[20%] min-[768px]:w-[50%] max-[767px]:w-full w-full px-[12px] bb-footer-toggle bb-footer-account\">
\t\t\t\t\t\t<div class=\"bb-footer-widget\">
\t\t\t\t\t\t\t<h4 class=\"bb-footer-heading font-quicksand leading-[1.2] text-[18px] font-bold tracking-[0] relative block w-full pb-[15px] capitalize max-[991px]:text-[14px]\">Awards</h4>
\t\t\t\t\t\t\t<div class=\"bb-footer-links bb-footer-dropdown hidden max-[991px]:mb-[35px]\">
\t\t\t\t\t\t\t\t<ul class=\"align-items-center\">
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">International</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Local</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Special and Souvenir</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t\t<div class=\"min-[992px]:w-[20%] min-[768px]:w-[50%] max-[767px]:w-full w-full px-[12px] bb-footer-toggle bb-footer-service\">
\t\t\t\t\t\t<div class=\"bb-footer-widget\">
\t\t\t\t\t\t\t<h4 class=\"bb-footer-heading font-quicksand leading-[1.2] text-[18px] font-bold tracking-[0] relative block w-full pb-[15px] capitalize max-[991px]:text-[14px]\">Newsroom</h4>
\t\t\t\t\t\t\t<div class=\"bb-footer-links bb-footer-dropdown hidden max-[991px]:mb-[35px]\">
\t\t\t\t\t\t\t\t<ul class=\"align-items-center\">
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Local News</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">International</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center mb-[16px] max-[991px]:mb-[15px] before:content-[''] before:w-[6px] before:h-[6px] before:bg-[#fff] before:rounded-full before:mr-[8px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"\" class=\"transition-all duration-300 ease-in-out font-Poppins text-[14px] leading-[20px] hover:text-[#6c7fd8] inline-block font-normal\">Press Release</a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div> #}
\t\t\t\t\t<div class=\"min-[992px]:w-[38%] max-[767px]:w-full w-full bb-footer-toggle bb-footer-contact\">
\t\t\t\t\t\t<div class=\"w-full px-[12px] bb-footer-toggle bb-footer-cont-social lg:text-right lg:items-end lg:flex lg:flex-col\">
\t\t\t\t\t\t\t<!-- Support -->
\t\t\t\t\t\t\t<div class=\"bb-footer-contact mb-[0px] lg:mb-[30px] w-full\">
\t\t\t\t\t\t\t\t<div class=\"bb-footer-widget\">
\t\t\t\t\t\t\t\t\t<h4 class=\"bb-footer-heading font-quicksand leading-[1.2] text-[18px] font-bold tracking-[0] relative block w-full pb-[15px] capitalize max-[991px]:text-[14px]\">
\t\t\t\t\t\t\t\t\t\tSupport
\t\t\t\t\t\t\t\t\t</h4>

\t\t\t\t\t\t\t\t\t<div class=\"bb-footer-links bb-footer-dropdown hidden max-[991px]:mb-[35px]\">
\t\t\t\t\t\t\t\t\t\t<ul class=\"align-items-center lg:items-end lg:flex lg:flex-col\">
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link bb-foo-call flex justify-start lg:justify-end max-[991px]:mb-[15px] mb-[16px] w-full\">
\t\t\t\t\t\t\t\t\t\t\t\t<!-- <span class=\"w-[25px] basis-auto grow-0 shrink-0\">
\t\t\t\t\t\t\t\t\t\t\t\t<i class=\"ri-whatsapp-line leading-[0] text-[18px] text-[#6c7fd8]\"></i>
\t\t\t\t\t\t\t\t\t\t\t\t</span> -->
\t\t\t\t\t\t\t\t\t\t\t\t<a
\t\t\t\t\t\t\t\t\t\t\t\t\t\thref=\"tel:08000016267\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"transition-all duration-[0.3s] ease-in-out font-Poppins text-[14px] leading-[20px] inline-block relative break-all tracking-[0] font-normal max-[1399px]:text-[15px] max-[1199px]:text-[14px] text-start lg:text-right lg:ml-auto\"
\t\t\t\t\t\t\t\t\t\t\t\t>
\t\t\t\t\t\t\t\t\t\t\t\t\t16267/08000016267
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"w-full px-[12px] bb-footer-toggle bb-footer-cont-social-share lg:text-right lg:items-end lg:flex lg:flex-col\">
\t\t\t\t\t\t\t<!-- Follow Walton -->
\t\t\t\t\t\t\t<div class=\"bb-footer-social w-full\">
\t\t\t\t\t\t\t\t<div class=\"bb-footer-widget\">
\t\t\t\t\t\t\t\t\t<h4 class=\"bb-footer-heading font-quicksand leading-[1.2] text-[18px] font-bold tracking-[0] relative block w-full pb-[15px] capitalize max-[991px]:text-[14px]\">
\t\t\t\t\t\t\t\t\t\tFOLLOW WALTON
\t\t\t\t\t\t\t\t\t</h4>

\t\t\t\t\t\t\t\t\t<div class=\"bb-footer-links bb-footer-dropdown hidden max-[991px]:mb-[35px]\">
\t\t\t\t\t\t\t\t\t\t<ul class=\"align-items-center flex flex-wrap items-center lg:justify-end\">
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.facebook.com/Waltonbd\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/fb.png\" alt=\"Facebook\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"https://x.com/WaltonBD_\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/twitter.png\" alt=\"Twitter\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.youtube.com/user/WaltonHil\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/youtube.png\" alt=\"YouTube\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.instagram.com/walton.refrigerator/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/instagram.png\" alt=\"Instagram\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"linkedin.com/company/walon-group/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/linkedin.png\" alt=\"LinkedIn\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t<li class=\"bb-footer-link leading-[1.5] flex items-center pr-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.pinterest.com/waltongroupBD/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/printerest.png\" alt=\"Pinterest\"/>
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t\t<div class=\"footer-bottom py-[10px] border-t-[1px] border-solid border-[#001531] max-[991px]:py-[15px]\">
\t\t\t<div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
\t\t\t\t<div class=\"flex flex-wrap w-full\">
\t\t\t\t\t<div class=\"bb-bottom-info w-full max-[991px]:flex-col px-[12px]\">
\t\t\t\t\t\t<div class=\"footer-copy max-[991px]:mb-[15px]\">
\t\t\t\t\t\t\t<div class=\"footer-bottom-copy max-[991px]:text-center\">
\t\t\t\t\t\t\t\t<div class=\"bb-copy text-[13px] tracking-[1px] text-center font-normal leading-[2]\">Copyright © <span class=\"text-[13px] tracking-[1px] text-center font-normal\" id=\"copyright_year\"></span> and all rights reserved by -
\t\t\t\t\t\t\t\t\tAll Sister Concerns of WALTON Group
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</footer>

<!-- Common Modal  -->
<div id=\"modalCommon\" class=\"fixed inset-0 hidden items-center justify-center bg-black/50 z-50\">
\t<div class=\"relative w-[575px] rounded-xl bg-white p-5\">
\t<button id=\"closeModal\" type=\"button\" class=\"bb-close-modal transition-all duration-[0.3s] ease-in-out w-[16px] h-[20px] absolute top-[-1px] right-[17px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>
\t\t<div id=\"modalMessage\" class=\"mt-2\"></div>
\t</div>
</div>
<!-- Back to top  -->
<a href=\"#Top\" class=\"back-to-top result-placeholder transition-all duration-[0.3s] ease-in-out w-[38px] h-[38px] hidden fixed right-[15px] bottom-[15px] z-[10] rounded-[20px] cursor-pointer bg-[#fff] text-[#6c7fd8] border-[1px] border-solid border-[#6c7fd8] text-center text-[22px] leading-[1.6]\">
\t<i class=\"ri-arrow-up-line text-[20px]\"></i>
\t<div class=\"back-to-top-wrap active-progress\">
\t\t<svg viewBox=\"-1 -1 102 102\" class=\"w-[36px] h-[36px] fixed right-[16px] bottom-[16px]\">
\t\t\t<path d=\"M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98\" class=\"fill-transparent stroke-[5px] stroke-[#6c7fd8]\"></path>
\t\t</svg>
\t</div>
</a>
<!-- </div> -->


<!-- My Theme JS -->
<!-- Plugins -->
<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/vendor/jquery.zoom.min.js\"></script>
<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/vendor/aos.js\"></script>
<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/vendor/swiper-bundle.min.js\"></script>
<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/vendor/smoothscroll.min.js\"></script>
<!-- <script src=\"{{ base }}extension/blueberry/catalog/view/javascript/vendor/countdownTimer.js\"></script> -->
<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/vendor/owl.carousel.min.js\"></script>
<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/vendor/slick.min.js\"></script>
<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/vendor/jquery-range-ui.min.js\"></script>

<!-- main-js -->
<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/common.js\"></script>
<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/main.js\"></script>
<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/custom.js\"></script>
<script src=\"{{ base }}extension/blueberry/catalog/view/javascript/quickview.js\"></script>
    <div class=\"bottom-navigation\">
        <nav class=\"fixed bottom-0 left-0 right-0 z-[9999] bg-[#05207D] border-t border-gray-100 shadow-[0_-8px_25px_rgba(0,0,0,.08)] lg:hidden\">
            <div class=\"grid grid-cols-4 h-[60px]\">
                <a href=\"{{ base }}\" class=\"group flex flex-col items-center justify-center\">
                    <div
                        class=\"flex items-center justify-center text-[#fff]\">
                        <svg xmlns=\"http://www.w3.org/2000/svg\"
                            width=\"22\"
                            height=\"22\"
                            viewBox=\"0 0 24 24\"
                            fill=\"currentColor\">
                            <path d=\"M12 3.2L3 10.7V20a1 1 0 0 0 1 1h5v-6a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v6h5a1 1 0 0 0 1-1v-9.3L12 3.2z\"/>
                        </svg>
                    </div>
                    <span class=\"mt-1 text-[12px] font-medium text-[#fff]\">
                        Home
                    </span>
                </a>

                <a href=\"javascript:void(0)\" class=\"group flex flex-col items-center justify-center bb-toggle-menu\">
                    <div
                        class=\"text-white flex items-center justify-center\">
                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"22\" height=\"22\" viewBox=\"0 0 24 24\" fill=\"currentColor\">
                            <path d=\"M3 3h7v7H3V3zm11 0h7v7h-7V3zM3 14h7v7H3v-7zm11 0h7v7h-7v-7z\"/>
                        </svg>
                    </div>
                    <span class=\"mt-1 text-[12px] font-medium text-[#fff]\">
                        Category
                    </span>
                </a>

                <a href=\"https://waltonplaza.com.bd\" target=\"_blank\" class=\"group flex flex-col items-center justify-center\">
                    <div
                        class=\"flex items-center justify-center text-[#fff]\">
                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"22\" height=\"22\" viewBox=\"0 0 24 24\" fill=\"currentColor\">
                        <path d=\"M3 4h2l2.2 10.2A2 2 0 0 0 9.2 16H18a2 2 0 0 0 1.9-1.4L22 7H7.1L6.7 5H3V4zm7 15a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm10 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z\"/>
                        </svg>
                    </div>
                    <span class=\"mt-1 text-[12px] font-medium text-[#fff]\">
                        Shop
                    </span>
                </a>

                <a href=\"javascript:void(0)\" class=\"group flex flex-col items-center justify-center bb-toggle-support-menu\">
                    <div
                        class=\"flex items-center justify-center text-[#fff]\">
                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"22\" height=\"22\" viewBox=\"0 0 24 24\" fill=\"currentColor\">
                            <path d=\"M12 3a7 7 0 0 0-7 7v4a2 2 0 0 0 2 2h1v-5h8v5h1a2 2 0 0 0 2-2v-4a7 7 0 0 0-7-7zm-3 8V9h2v2H9zm4 0V9h2v2h-2zm-1 8c-1.7 0-3-1.3-3-3h2a1 1 0 1 0 2 0h2c0 1.7-1.3 3-3 3zm8-9v4h1a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-1zm-16 0H3a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h1v-4z\"/>
                        </svg>
                    </div>
                    <span class=\"mt-1 text-[12px] font-medium text-[#fff]\">
                        Explore
                    </span>
                </a>

            </div>

        </nav>
        <div id=\"bb-support-menu\" class=\"fixed top-0 right-0 z-[77]  mt-[60px] w-[340px] max-[480px]:w-[300px] h-full bg-white translate-x-full transition-transform duration-300 overflow-auto\">

            <div class=\"flex items-center justify-between p-5 border-b\">
                <h3 class=\"text-lg font-semibold\">Explore</h3>
\t\t\t\t<button type=\"button\" class=\"bb-close-common-btn bb-close-support transition-all duration-[0.3s] ease-in-out w-[25px] h-[25px] absolute top-[15px] right-[-0px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>
                {# <button type=\"button\" class=\"bb-close-support text-3xl text-red-500\">
                    &times;
                </button> #}
            </div>

            <div class=\"bb-menu-inner p-3\">
                <div class=\"bb-menu-content pb-12\">
                    <ul>
                        <li class=\"relative\">
                            <a href=\"about\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">About</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"Message-from-Chairman\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Message from Chairman</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"Global-Operation\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Global Operations</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"awards\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Awards</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"accreditation\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Accreditation</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"documentary\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Documentary</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"contact\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Contact Us</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"sales-outlet\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Store Locator</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"https://waltonplaza.com.bd/plaza-list\" target=\"_blank\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Sales Outlet</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"sales-outlet\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Customer Care</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"service-request\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Service Request</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"csm-status\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Service Status</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"sabout-product-registration\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Product Registration</a>
                        </li>
                        <li class=\"relative\">
                            <a href=\"https://blog.waltonbd.com\" target=\"_blank\" class=\"transition-all duration-[0.3s] ease-in-out mb-[9px] p-[12px] block font-Poppins capitalize text-[#686e7d] border-[1px] border-solid border-[#eee] rounded-[10px] text-[15px] font-medium leading-[24px] tracking-[0.03rem]\">Blog</a>
                        </li>
                    </ul>
                </div>
                <div class=\"header-res-lan-curr\">
                    <!-- Social Start -->
                    <div class=\"header-res-social mt-[30px]\">
                        <div class=\"header-top-social\">
                            <ul class=\"flex flex-row justify-center mb-[0]\">
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center mr-[.5rem]\">
                                    <a href=\"https://www.facebook.com/Waltonbd\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                        <img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/fb.png\" alt=\"Facebook\" />
                                            </a>
                                </li>
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center mr-[.5rem]\">
                                    <a href=\"https://x.com/WaltonBD_\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                            <img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/twitter.png\" alt=\"Twitter\" />
                                            </a>
                                </li>
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center mr-[.5rem]\">
                                    <a href=\"https://www.youtube.com/user/WaltonHil\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                        <img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/youtube.png\" alt=\"YouTube\" />
                                    </a>
                                </li>
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center mr-[.5rem]\">
                                    <a href=\"https://www.instagram.com/walton.refrigerator/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                        <img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/instagram.png\" alt=\"Instagram\" />
                                    </a>
                                </li>
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center mr-[.5rem]\">
                                    <a href=\"https://www.linkedin.com/company/walton-group/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                        <img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/linkedin.png\" alt=\"LinkedIn\" />
                                    </a>
                                </li>
                                <li class=\"list-inline-item w-[30px] h-[30px] flex items-center justify-center\">
                                    <a href=\"https://www.pinterest.com/waltongroupBD/\" class=\"transition-all duration-[0.3s] ease-in-out w-[30px] h-[30px] rounded-[5px] flex items-center justify-center text-[15px] leading-[20px] relative break-all font-normal bg-[#002453] rounded-full\">
                                        <img src=\"{{ base }}extension/blueberry/catalog/view/img/social-media/printerest.png\" alt=\"Pinterest\" />
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Social End -->
                </div>
            </div>

        </div>
    </div>
</body>
</html>
", "extension/blueberry/catalog/view/template/common/footer.twig", "C:\\xampp\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\common\\footer.twig");
    }
}
