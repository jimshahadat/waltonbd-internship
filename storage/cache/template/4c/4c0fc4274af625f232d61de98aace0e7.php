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

/* extension/waltonbd_eta/catalog/view/template/module/eta_box.twig */
class __TwigTemplate_e511d59218f0ee7d1bee10dc71ab5a49 extends Template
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
        // line 4
        yield "<div class=\"wbd-eta-box mb-[24px] rounded-[12px] border border-[#e5e7eb] bg-[#fbfbfe] p-[20px]\">

  ";
        // line 7
        yield "  <div class=\"mb-[14px] pb-[12px] border-b border-[#e5e7eb]\">
    <h4 class=\"font-quicksand text-[20px] font-bold leading-[1.2] text-[#3d4750] mb-[2px]\">";
        // line 8
        yield ($context["heading_title"] ?? null);
        yield "</h4>
    ";
        // line 9
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "title", [], "any", false, false, false, 9)) {
            // line 10
            yield "      <p class=\"text-[15px] font-semibold text-[#6c7fd8] mb-0\">";
            yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "title", [], "any", false, false, false, 10);
            yield "</p>
    ";
        }
        // line 12
        yield "  </div>

  ";
        // line 15
        yield "  <div class=\"grid grid-cols-1 md:grid-cols-2 gap-x-[32px] gap-y-0 text-[13.5px] leading-[2] text-[#686e7d]\">

    ";
        // line 18
        yield "    <div>
      ";
        // line 20
        yield "      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">";
        // line 21
        yield ($context["text_eta_model"] ?? null);
        yield ":</span>
        <span>";
        // line 22
        yield ($context["model"] ?? null);
        yield "</span>
      </p>

      ";
        // line 26
        yield "      <p class=\"flex flex-wrap gap-[6px] mt-[4px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">";
        // line 27
        yield ($context["text_eta_entry_date"] ?? null);
        yield ":</span>
        <span class=\"text-[#1a7f37] font-medium\">";
        // line 28
        yield ($context["entry_date"] ?? null);
        yield "</span>
      </p>
      <p class=\"flex flex-wrap gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">";
        // line 31
        yield ($context["text_eta_eta_date"] ?? null);
        yield ":</span>
        <span class=\"text-[#c62828] font-medium\">";
        // line 32
        yield ($context["eta_date"] ?? null);
        yield "</span>
      </p>

      ";
        // line 36
        yield "      <p class=\"flex gap-[6px] mt-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">";
        // line 37
        yield ($context["text_eta_description"] ?? null);
        yield ":</span>
        <span>";
        // line 38
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "eta_description", [], "any", false, false, false, 38);
        yield "</span>
      </p>

      ";
        // line 42
        yield "      <p class=\"flex gap-[6px] mt-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">";
        // line 43
        yield ($context["text_eta_informed_by"] ?? null);
        yield ":</span>
        <span>";
        // line 44
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "inform_by", [], "any", false, false, false, 44);
        yield "</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">";
        // line 47
        yield ($context["text_eta_proposed_by"] ?? null);
        yield ":</span>
        <span>";
        // line 48
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "proposed_by", [], "any", false, false, false, 48);
        yield "</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">";
        // line 51
        yield ($context["text_eta_model_manager"] ?? null);
        yield ":</span>
        <span>";
        // line 52
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "model_manager", [], "any", false, false, false, 52);
        yield "</span>
      </p>

      ";
        // line 56
        yield "      <p class=\"flex gap-[6px] mt-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">";
        // line 57
        yield ($context["text_eta_mode"] ?? null);
        yield ":</span>
        <span>";
        // line 58
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "eta_mode", [], "any", false, false, false, 58);
        yield "</span>
      </p>
    </div>

    ";
        // line 63
        yield "    <div>
      ";
        // line 65
        yield "      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">";
        // line 66
        yield ($context["text_eta_manufacturing"] ?? null);
        yield ":</span>
        <span>";
        // line 67
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "eta_manufacturing_parts", [], "any", false, false, false, 67);
        yield "</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">";
        // line 70
        yield ($context["text_eta_import_parts"] ?? null);
        yield ":</span>
        <span>";
        // line 71
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "eta_import_parts", [], "any", false, false, false, 71);
        yield "</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">";
        // line 74
        yield ($context["text_eta_local_parts"] ?? null);
        yield ":</span>
        <span>";
        // line 75
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "eta_local_parts", [], "any", false, false, false, 75);
        yield "</span>
      </p>

      ";
        // line 79
        yield "      <p class=\"flex gap-[6px] mt-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">";
        // line 80
        yield ($context["text_eta_current_status"] ?? null);
        yield ":</span>
        <span class=\"font-medium text-[#6c7fd8]\">";
        // line 81
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "eta_status", [], "any", false, false, false, 81);
        yield "</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">";
        // line 84
        yield ($context["text_eta_price_range"] ?? null);
        yield ":</span>
        <span>";
        // line 85
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "eta_price_range", [], "any", false, false, false, 85);
        yield "</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">";
        // line 88
        yield ($context["text_eta_reference"] ?? null);
        yield ":</span>
        <span>";
        // line 89
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "eta_reference_sample", [], "any", false, false, false, 89);
        yield "</span>
      </p>

      ";
        // line 93
        yield "      <p class=\"flex gap-[6px] mt-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">";
        // line 94
        yield ($context["text_eta_additional_note"] ?? null);
        yield ":</span>
        <span>";
        // line 95
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "eta_additional_note", [], "any", false, false, false, 95);
        yield "</span>
      </p>

      ";
        // line 99
        yield "      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">";
        // line 100
        yield ($context["text_eta_reason"] ?? null);
        yield ":</span>
        <span>";
        // line 101
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "reason", [], "any", false, false, false, 101);
        yield "</span>
      </p>

      ";
        // line 105
        yield "      <p class=\"flex gap-[6px] mt-[6px] text-[#1a7f37]\">
        <span class=\"font-semibold min-w-[150px] shrink-0\">";
        // line 106
        yield ($context["text_eta_last_updated"] ?? null);
        yield ":</span>
        <span>";
        // line 107
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["latest"] ?? null), "created_at_format", [], "any", false, false, false, 107);
        yield "</span>
      </p>
    </div>

  </div>";
        // line 112
        yield "</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/waltonbd_eta/catalog/view/template/module/eta_box.twig";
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
        return array (  277 => 112,  270 => 107,  266 => 106,  263 => 105,  257 => 101,  253 => 100,  250 => 99,  244 => 95,  240 => 94,  237 => 93,  231 => 89,  227 => 88,  221 => 85,  217 => 84,  211 => 81,  207 => 80,  204 => 79,  198 => 75,  194 => 74,  188 => 71,  184 => 70,  178 => 67,  174 => 66,  171 => 65,  168 => 63,  161 => 58,  157 => 57,  154 => 56,  148 => 52,  144 => 51,  138 => 48,  134 => 47,  128 => 44,  124 => 43,  121 => 42,  115 => 38,  111 => 37,  108 => 36,  102 => 32,  98 => 31,  92 => 28,  88 => 27,  85 => 26,  79 => 22,  75 => 21,  72 => 20,  69 => 18,  65 => 15,  61 => 12,  55 => 10,  53 => 9,  49 => 8,  46 => 7,  42 => 4,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# ETA info box — 2-column layout inside the ETA History tab.
   Left column: dates, description, people, mode.
   Right column: parts, status, price, sample, note, reason, last updated. #}
<div class=\"wbd-eta-box mb-[24px] rounded-[12px] border border-[#e5e7eb] bg-[#fbfbfe] p-[20px]\">

  {# ---- header ---- #}
  <div class=\"mb-[14px] pb-[12px] border-b border-[#e5e7eb]\">
    <h4 class=\"font-quicksand text-[20px] font-bold leading-[1.2] text-[#3d4750] mb-[2px]\">{{ heading_title }}</h4>
    {% if latest.title %}
      <p class=\"text-[15px] font-semibold text-[#6c7fd8] mb-0\">{{ latest.title }}</p>
    {% endif %}
  </div>

  {# ---- 2-column grid ---- #}
  <div class=\"grid grid-cols-1 md:grid-cols-2 gap-x-[32px] gap-y-0 text-[13.5px] leading-[2] text-[#686e7d]\">

    {# ===== LEFT COLUMN ===== #}
    <div>
      {# Model #}
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">{{ text_eta_model }}:</span>
        <span>{{ model }}</span>
      </p>

      {# Entry Date & ETA Date #}
      <p class=\"flex flex-wrap gap-[6px] mt-[4px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">{{ text_eta_entry_date }}:</span>
        <span class=\"text-[#1a7f37] font-medium\">{{ entry_date }}</span>
      </p>
      <p class=\"flex flex-wrap gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">{{ text_eta_eta_date }}:</span>
        <span class=\"text-[#c62828] font-medium\">{{ eta_date }}</span>
      </p>

      {# Description #}
      <p class=\"flex gap-[6px] mt-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">{{ text_eta_description }}:</span>
        <span>{{ latest.eta_description }}</span>
      </p>

      {# People #}
      <p class=\"flex gap-[6px] mt-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">{{ text_eta_informed_by }}:</span>
        <span>{{ latest.inform_by }}</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">{{ text_eta_proposed_by }}:</span>
        <span>{{ latest.proposed_by }}</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">{{ text_eta_model_manager }}:</span>
        <span>{{ latest.model_manager }}</span>
      </p>

      {# Mode #}
      <p class=\"flex gap-[6px] mt-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[130px] shrink-0\">{{ text_eta_mode }}:</span>
        <span>{{ latest.eta_mode }}</span>
      </p>
    </div>

    {# ===== RIGHT COLUMN ===== #}
    <div>
      {# Parts #}
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">{{ text_eta_manufacturing }}:</span>
        <span>{{ latest.eta_manufacturing_parts }}</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">{{ text_eta_import_parts }}:</span>
        <span>{{ latest.eta_import_parts }}</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">{{ text_eta_local_parts }}:</span>
        <span>{{ latest.eta_local_parts }}</span>
      </p>

      {# Status + Price #}
      <p class=\"flex gap-[6px] mt-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">{{ text_eta_current_status }}:</span>
        <span class=\"font-medium text-[#6c7fd8]\">{{ latest.eta_status }}</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">{{ text_eta_price_range }}:</span>
        <span>{{ latest.eta_price_range }}</span>
      </p>
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">{{ text_eta_reference }}:</span>
        <span>{{ latest.eta_reference_sample }}</span>
      </p>

      {# Additional Note #}
      <p class=\"flex gap-[6px] mt-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">{{ text_eta_additional_note }}:</span>
        <span>{{ latest.eta_additional_note }}</span>
      </p>

      {# Reason #}
      <p class=\"flex gap-[6px]\">
        <span class=\"font-semibold text-[#3d4750] min-w-[150px] shrink-0\">{{ text_eta_reason }}:</span>
        <span>{{ latest.reason }}</span>
      </p>

      {# Last Updated #}
      <p class=\"flex gap-[6px] mt-[6px] text-[#1a7f37]\">
        <span class=\"font-semibold min-w-[150px] shrink-0\">{{ text_eta_last_updated }}:</span>
        <span>{{ latest.created_at_format }}</span>
      </p>
    </div>

  </div>{# end 2-col grid #}
</div>
", "extension/waltonbd_eta/catalog/view/template/module/eta_box.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\waltonbd_eta\\catalog\\view\\template\\module\\eta_box.twig");
    }
}
