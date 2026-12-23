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

/* extension/blueberry/catalog/view/template/product/thumb.twig */
class __TwigTemplate_109e70bc68c731c9bc64fcc8024d4677 extends Template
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
        yield "<div class=\"product-thumb pro-bb-content w-full h-full flex flex-col\" data-aos=\"fade-up\" data-aos-duration=\"1000\">
    <div class=\"bb-pro-box bg-[#fff] border-[1px] border-solid border-[#eee] rounded-[20px] h-full flex flex-col\">
      <div class=\"bb-pro-img overflow-hidden relative border-b-[1px] border-solid border-[#eee] z-[4]\">
            <a href=\"";
        // line 4
        yield ($context["href"] ?? null);
        yield "\">
                <div class=\"mt-2 ml-2 h-[40px]\">
                    ";
        // line 6
        if (($context["product_ribbon"] ?? null)) {
            // line 7
            yield "                    ";
            $context["ribbon_bg"] = (((array_key_exists("ribbon_bg_color", $context) && ($context["ribbon_bg_color"] ?? null))) ? (($context["ribbon_bg_color"] ?? null)) : ("#000000"));
            // line 8
            yield "                    ";
            $context["ribbon_text"] = (((array_key_exists("ribbon_text_color", $context) && ($context["ribbon_text_color"] ?? null))) ? (($context["ribbon_text_color"] ?? null)) : ("#ffffff"));
            // line 9
            yield "                    <div class=\"inline-flex items-center text-[12px] pl-1 pr-6 py-1 rounded-[25px_0px_40px_25px]\"
                         style=\"background-color: ";
            // line 10
            yield ($context["ribbon_bg"] ?? null);
            yield "; color: ";
            yield ($context["ribbon_text"] ?? null);
            yield ";\">
                        <div class=\"w-5 h-5 bg-white rounded-full flex-shrink-0 mr-2\"></div>
                        <span class=\"tracking-wide\">";
            // line 12
            yield ($context["product_ribbon"] ?? null);
            yield "</span>
                    </div>
                    ";
        }
        // line 15
        yield "                </div>

              <div class=\"inner-img relative block overflow-hidden pointer-events-none rounded-t-[20px]\">
                  <img class=\"main-img transition-all duration-[0.3s] ease-in-out w-full\" src=\"";
        // line 18
        yield ($context["thumb"] ?? null);
        yield "\" alt=\"";
        yield ($context["name"] ?? null);
        yield "\" title=\"";
        yield ($context["name"] ?? null);
        yield "\" onerror=\"this.onerror=null; this.src='";
        yield ($context["base_url"] ?? null);
        yield "extension/blueberry/catalog/view/img/no_image.png';\">
                  ";
        // line 19
        if (($context["hover_thumb"] ?? null)) {
            // line 20
            yield "                  <img class=\"hover-img transition-all duration-[0.3s] ease-in-out absolute z-[2] top-[0] left-[0] opacity-[0] w-full\" src=\"";
            yield ($context["hover_thumb"] ?? null);
            yield "\"
                      alt=\"";
            // line 21
            yield ($context["name"] ?? null);
            yield "\">
                  ";
        }
        // line 23
        yield "              </div>
            </a>
            <form method=\"post\"
                data-oc-toggle=\"ajax\">
                <ul class=\"bb-pro-actions transition-all duration-300 ease-in-out my-0 absolute z-[9] left-0 right-0 bottom-0 flex flex-row items-center justify-center opacity-0 group-hover:opacity-100 max-md:opacity-100 max-md:left-auto max-md:right-[10px] max-md:bottom-[10px] max-md:justify-end\">
                    <!-- WISHLIST -->
                    ";
        // line 40
        yield "
                    <!-- QUICK VIEW (NO FORM ACTION NEEDED) -->
                    <li class=\"w-[35px] h-[35px] mx-[2px] flex items-center justify-center bg-white border border-gray-200 rounded-[10px] hover:bg-blue-50 transition\">

                        <a href=\"javascript:void(0)\"
                        class=\"bb-modal-toggle w-full h-full flex items-center justify-center\"
                        title=\"Quick View\"
                        data-product-id=\"";
        // line 47
        yield ($context["product_id"] ?? null);
        yield "\">

                            <i class=\"ri-eye-line text-[18px] text-gray-600 hover:text-blue-500 transition\"></i>
                        </a>

                    </li>

                    <!-- COMPARE -->
                    <li class=\"w-[35px] h-[35px] mx-[2px] flex items-center justify-center bg-white border border-gray-200 rounded-[10px] hover:bg-purple-50 transition\">

                        <button type=\"submit\"
                            formaction=\"";
        // line 58
        yield ($context["compare_add"] ?? null);
        yield "\"
                            title=\"";
        // line 59
        yield ($context["button_compare"] ?? null);
        yield "\"
                            class=\"commonModal w-full h-full flex items-center justify-center\">

                            <i class=\"ri-repeat-line text-[18px] text-gray-600 hover:text-purple-500 transition\"></i>
                        </button>

                    </li>

                </ul>

                <!-- hidden fields (VERY IMPORTANT for OpenCart) -->
                <input type=\"hidden\" name=\"product_id\" value=\"";
        // line 70
        yield ($context["product_id"] ?? null);
        yield "\"/>

            </form>
      </div>
      <div class=\"bb-pro-contact p-[20px] flex-1 flex flex-col\">
          <h4 class=\"bb-pro-title mb-[8px] text-[16px] leading-[18px]\">
          <a href=\"";
        // line 76
        yield ($context["href"] ?? null);
        yield "\" class=\"transition-all duration-[0.3s] ease-in-out font-quicksand w-full block whitespace-nowrap overflow-hidden text-ellipsis text-[15px] leading-[18px] text-[#3d4750] font-semibold tracking-[0.03rem]\" title=\"";
        yield ($context["name"] ?? null);
        yield "\" >";
        yield ($context["name"] ?? null);
        yield "</a></h4>
          <p class=\"hidden font-Poppins text-[14px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\">
              ";
        // line 79
        yield "          </p>
          ";
        // line 80
        if (($context["price"] ?? null)) {
            // line 81
            yield "          <div class=\"bb-price flex flex-wrap justify-between\">
               ";
            // line 82
            if ( !($context["special"] ?? null)) {
                // line 83
                yield "              <div class=\"inner-price mx-[-3px]\">
                  <span class=\"new-price px-[3px] text-[16px] text-[#686e7d] font-bold\">";
                // line 84
                yield ($context["price"] ?? null);
                yield "
                   ";
                // line 85
                if (($context["tax_class_id"] ?? null)) {
                    // line 86
                    yield "                        <span class=\"price-tax\">+ VAT</span>
                    ";
                }
                // line 88
                yield "                  </span>
              </div>
              ";
            } else {
                // line 91
                yield "              <div class=\"inner-price mx-[-3px]\">
                  <span class=\"new-price px-[3px] text-[16px] text-[#686e7d] font-bold\">";
                // line 92
                yield ($context["special"] ?? null);
                yield "</span>
                  <span class=\"old-price px-[3px] text-[14px] text-[#686e7d] line-through\">";
                // line 93
                yield ($context["price"] ?? null);
                yield " 
                    ";
                // line 94
                if (($context["tax_class_id"] ?? null)) {
                    // line 95
                    yield "                        <span class=\"price-tax\">+ VAT</span>
                    ";
                }
                // line 97
                yield "                  </span>
              </div>
              ";
            }
            // line 100
            yield "          </div>
          ";
        }
        // line 102
        yield "      </div>
  </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/blueberry/catalog/view/template/product/thumb.twig";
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
        return array (  224 => 102,  220 => 100,  215 => 97,  211 => 95,  209 => 94,  205 => 93,  201 => 92,  198 => 91,  193 => 88,  189 => 86,  187 => 85,  183 => 84,  180 => 83,  178 => 82,  175 => 81,  173 => 80,  170 => 79,  161 => 76,  152 => 70,  138 => 59,  134 => 58,  120 => 47,  111 => 40,  103 => 23,  98 => 21,  93 => 20,  91 => 19,  81 => 18,  76 => 15,  70 => 12,  63 => 10,  60 => 9,  57 => 8,  54 => 7,  52 => 6,  47 => 4,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"product-thumb pro-bb-content w-full h-full flex flex-col\" data-aos=\"fade-up\" data-aos-duration=\"1000\">
    <div class=\"bb-pro-box bg-[#fff] border-[1px] border-solid border-[#eee] rounded-[20px] h-full flex flex-col\">
      <div class=\"bb-pro-img overflow-hidden relative border-b-[1px] border-solid border-[#eee] z-[4]\">
            <a href=\"{{ href }}\">
                <div class=\"mt-2 ml-2 h-[40px]\">
                    {% if product_ribbon %}
                    {% set ribbon_bg   = ribbon_bg_color is defined and ribbon_bg_color   ? ribbon_bg_color   : '#000000' %}
                    {% set ribbon_text = ribbon_text_color is defined and ribbon_text_color ? ribbon_text_color : '#ffffff' %}
                    <div class=\"inline-flex items-center text-[12px] pl-1 pr-6 py-1 rounded-[25px_0px_40px_25px]\"
                         style=\"background-color: {{ ribbon_bg }}; color: {{ ribbon_text }};\">
                        <div class=\"w-5 h-5 bg-white rounded-full flex-shrink-0 mr-2\"></div>
                        <span class=\"tracking-wide\">{{ product_ribbon }}</span>
                    </div>
                    {% endif %}
                </div>

              <div class=\"inner-img relative block overflow-hidden pointer-events-none rounded-t-[20px]\">
                  <img class=\"main-img transition-all duration-[0.3s] ease-in-out w-full\" src=\"{{ thumb }}\" alt=\"{{ name }}\" title=\"{{ name }}\" onerror=\"this.onerror=null; this.src='{{ base_url }}extension/blueberry/catalog/view/img/no_image.png';\">
                  {% if hover_thumb %}
                  <img class=\"hover-img transition-all duration-[0.3s] ease-in-out absolute z-[2] top-[0] left-[0] opacity-[0] w-full\" src=\"{{ hover_thumb }}\"
                      alt=\"{{ name }}\">
                  {% endif %}
              </div>
            </a>
            <form method=\"post\"
                data-oc-toggle=\"ajax\">
                <ul class=\"bb-pro-actions transition-all duration-300 ease-in-out my-0 absolute z-[9] left-0 right-0 bottom-0 flex flex-row items-center justify-center opacity-0 group-hover:opacity-100 max-md:opacity-100 max-md:left-auto max-md:right-[10px] max-md:bottom-[10px] max-md:justify-end\">
                    <!-- WISHLIST -->
                    {# <li class=\"w-[35px] h-[35px] mx-[2px] flex items-center justify-center bg-white border border-gray-200 rounded-[10px] hover:bg-red-50 transition\">

                        <button type=\"submit\"
                            formaction=\"{{ wishlist_add }}\"
                            title=\"{{ button_wishlist }}\"
                            class=\"w-full h-full flex items-center justify-center\">

                            <i class=\"ri-heart-line text-[18px] text-gray-600 hover:text-red-500 transition\"></i>
                        </button>

                    </li> #}

                    <!-- QUICK VIEW (NO FORM ACTION NEEDED) -->
                    <li class=\"w-[35px] h-[35px] mx-[2px] flex items-center justify-center bg-white border border-gray-200 rounded-[10px] hover:bg-blue-50 transition\">

                        <a href=\"javascript:void(0)\"
                        class=\"bb-modal-toggle w-full h-full flex items-center justify-center\"
                        title=\"Quick View\"
                        data-product-id=\"{{product_id}}\">

                            <i class=\"ri-eye-line text-[18px] text-gray-600 hover:text-blue-500 transition\"></i>
                        </a>

                    </li>

                    <!-- COMPARE -->
                    <li class=\"w-[35px] h-[35px] mx-[2px] flex items-center justify-center bg-white border border-gray-200 rounded-[10px] hover:bg-purple-50 transition\">

                        <button type=\"submit\"
                            formaction=\"{{ compare_add }}\"
                            title=\"{{ button_compare }}\"
                            class=\"commonModal w-full h-full flex items-center justify-center\">

                            <i class=\"ri-repeat-line text-[18px] text-gray-600 hover:text-purple-500 transition\"></i>
                        </button>

                    </li>

                </ul>

                <!-- hidden fields (VERY IMPORTANT for OpenCart) -->
                <input type=\"hidden\" name=\"product_id\" value=\"{{ product_id }}\"/>

            </form>
      </div>
      <div class=\"bb-pro-contact p-[20px] flex-1 flex flex-col\">
          <h4 class=\"bb-pro-title mb-[8px] text-[16px] leading-[18px]\">
          <a href=\"{{ href }}\" class=\"transition-all duration-[0.3s] ease-in-out font-quicksand w-full block whitespace-nowrap overflow-hidden text-ellipsis text-[15px] leading-[18px] text-[#3d4750] font-semibold tracking-[0.03rem]\" title=\"{{ name }}\" >{{ name }}</a></h4>
          <p class=\"hidden font-Poppins text-[14px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem]\">
              {# {{ description }} #}
          </p>
          {% if price %}
          <div class=\"bb-price flex flex-wrap justify-between\">
               {% if not special %}
              <div class=\"inner-price mx-[-3px]\">
                  <span class=\"new-price px-[3px] text-[16px] text-[#686e7d] font-bold\">{{ price }}
                   {% if tax_class_id %}
                        <span class=\"price-tax\">+ VAT</span>
                    {% endif %}
                  </span>
              </div>
              {% else %}
              <div class=\"inner-price mx-[-3px]\">
                  <span class=\"new-price px-[3px] text-[16px] text-[#686e7d] font-bold\">{{ special }}</span>
                  <span class=\"old-price px-[3px] text-[14px] text-[#686e7d] line-through\">{{ price }} 
                    {% if tax_class_id %}
                        <span class=\"price-tax\">+ VAT</span>
                    {% endif %}
                  </span>
              </div>
              {% endif %}
          </div>
          {% endif %}
      </div>
  </div>
</div>
", "extension/blueberry/catalog/view/template/product/thumb.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\product\\thumb.twig");
    }
}
