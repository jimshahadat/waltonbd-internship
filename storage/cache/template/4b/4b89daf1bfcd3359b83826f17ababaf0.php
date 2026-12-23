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

/* extension/blueberry/catalog/view/template/module/filter.twig */
class __TwigTemplate_5ca65f6d5fb5252cfce3b7febb182526 extends Template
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
        yield "<div class=\"bb-sidebar-block pt-4\">

\t<div class=\"bb-sidebar-title mb-[20px] flex items-center justify-between\">
\t\t<h3 class=\"font-quicksand text-[18px] tracking-[0.03rem] leading-[1.2] font-bold text-[#3d4750]\">
\t\t\t";
        // line 5
        yield ($context["heading_title"] ?? null);
        yield "
\t\t</h3>
\t</div>

\t";
        // line 9
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["filter_groups"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["filter_group"]) {
            // line 10
            yield "
\t\t<div class=\"border-b border-solid border-[#eee] mb-[10px] last:border-b-0\">

\t\t\t<h4 class=\"text-[16px] font-semibold text-[#3d4750] mb-[10px]\">
\t\t\t\t";
            // line 14
            yield CoreExtension::getAttribute($this->env, $this->source, $context["filter_group"], "name", [], "any", false, false, false, 14);
            yield "
\t\t\t</h4>

\t\t\t<div id=\"filter-group-";
            // line 17
            yield CoreExtension::getAttribute($this->env, $this->source, $context["filter_group"], "filter_group_id", [], "any", false, false, false, 17);
            yield "\">
\t\t\t\t<ul>

\t\t\t\t\t";
            // line 20
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["filter_group"], "filter", [], "any", false, false, false, 20));
            foreach ($context['_seq'] as $context["_key"] => $context["filter"]) {
                // line 21
                yield "
\t\t\t\t\t\t<li class=\"relative block mb-[8px]\">

\t\t\t\t\t\t\t<label class=\"bb-sidebar-block-item relative flex items-center cursor-pointer\">

\t\t\t\t\t\t\t\t<input
\t\t\t\t\t\t\t\t\t\ttype=\"checkbox\"
\t\t\t\t\t\t\t\t\t\tname=\"filter[]\"
\t\t\t\t\t\t\t\t\t\tvalue=\"";
                // line 29
                yield CoreExtension::getAttribute($this->env, $this->source, $context["filter"], "filter_id", [], "any", false, false, false, 29);
                yield "\"
\t\t\t\t\t\t\t\t\t\tid=\"input-filter-";
                // line 30
                yield CoreExtension::getAttribute($this->env, $this->source, $context["filter"], "filter_id", [], "any", false, false, false, 30);
                yield "\"
\t\t\t\t\t\t\t\t\t\tclass=\"mr-3 h-[18px] w-[18px] rounded border-[#ddd]\"
\t\t\t\t\t\t\t\t\t\t";
                // line 32
                if (CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["filter"], "filter_id", [], "any", false, false, false, 32), ($context["filter_category"] ?? null))) {
                    yield "checked";
                }
                // line 33
                yield "\t\t\t\t\t\t\t\t>

\t\t\t\t\t\t\t\t<span class=\"text-[#777] text-[14px] leading-[20px] font-normal capitalize\">
                                    ";
                // line 36
                yield CoreExtension::getAttribute($this->env, $this->source, $context["filter"], "name", [], "any", false, false, false, 36);
                yield "
                                </span>

\t\t\t\t\t\t\t</label>

\t\t\t\t\t\t</li>

\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['filter'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 44
            yield "
\t\t\t\t</ul>
\t\t\t</div>

\t\t</div>

\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['filter_group'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 51
        yield "
\t<div class=\"text-center\">
        <button
            type=\"button\"
            id=\"button-clear-filters\"
            class=\"hidden bg-red-500 hover:bg-red-600 text-white font-medium py-1 px-4 rounded-lg transition-all duration-300\">
            <i class=\"ri-refresh-line mr-2\"></i>
            Reset
        </button>
    </div>

</div>


<script type=\"text/javascript\"><!--
    \$(document).ready(function () {
        var baseUrl = '";
        // line 67
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["action"] ?? null), "js");
        yield "';
        var debounceTimer = null;

        // Cache stable selectors once — these elements are never destroyed by
        // the AJAX swap, only #category-products' *contents* are replaced.
        var \$categoryProducts = \$('#category-products');
        var \$toggleControls = \$('input[name^=\"filter\"], #input-sort, #input-limit');
        var \$clearLink = \$('#button-clear-filters');
        var \$slider = \$('#slider-range');

        // Price filter starts from whatever the server already rendered
        // into the slider's data attributes (i.e. the current price_min/
        // price_max query string, if any).
        var sliderValueMin = \$slider.data('value-min');
        var sliderValueMax = \$slider.data('value-max');

        var priceFilter = {
            min: (sliderValueMin !== undefined && sliderValueMin !== '') ? parseInt(sliderValueMin, 10) : null,
            max: (sliderValueMax !== undefined && sliderValueMax !== '') ? parseInt(sliderValueMax, 10) : null
        };

        function loadCategoryProducts(url) {
            var separator = url.indexOf('?') > -1 ? '&' : '?';
            var ajaxUrl = url + separator + 'ajax=1';

            \$categoryProducts.css('opacity', '0.5');
            \$toggleControls.prop('disabled', true);

            \$.ajax({
                url: ajaxUrl,
                type: 'get',
                dataType: 'json',
                success: function (json) {
                    if (json['success']) {
                        \$categoryProducts.html(json['html']);
                        history.pushState({}, '', url);
                    }
                },
                error: function () {
                },
                complete: function () {
                    \$categoryProducts.css('opacity', '1');
                    \$toggleControls.prop('disabled', false);
                    updateClearLink();

                    // Let main.js know the product list markup was replaced
                    // so it can reapply the saved grid/list view state.
                    \$(document).trigger('category:updated');
                }
            });
        }

        function appendParam(url, key, value) {
            var separator = url.indexOf('?') > -1 ? '&' : '?';
            return url + separator + key + '=' + value;
        }

        function buildFilterUrl() {
            var filter = [];
            \$('input[name^=\"filter\"]:checked').each(function () {
                filter.push(this.value);
            });

            var url = baseUrl;

            if (filter.length > 0) {
                url = appendParam(url, 'filter', filter.join(','));
            }

            if (priceFilter.min !== null) {
                url = appendParam(url, 'price_min', priceFilter.min);
            }

            if (priceFilter.max !== null) {
                url = appendParam(url, 'price_max', priceFilter.max);
            }

            return url;
        }

        function updateClearLink() {
            var hasFilters = \$('input[name^=\"filter\"]:checked').length > 0;
            if (hasFilters) {
                \$clearLink.removeClass('hidden');
            } else {
                \$clearLink.addClass('hidden');
            }
        }

        // Delegated bindings — safe even if any of these controls are ever
        // re-rendered inside an AJAX response in the future.
        \$(document).on('change', '#input-sort, #input-limit', function () {
            loadCategoryProducts(this.value);
        });

        \$(document).on('click', '.pagination a', function (e) {
            e.preventDefault();
            loadCategoryProducts(\$(this).attr('href'));
        });

        \$(document).on('change', 'input[name^=\"filter\"]', function () {
            \$('input[name^=\"filter\"][value=\"' + this.value + '\"]').prop('checked', this.checked);

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                loadCategoryProducts(buildFilterUrl());
            }, 300);
        });

        \$(document).on('click', '#button-clear-filters', function () {
            \$('input[name^=\"filter\"]:checked').prop('checked', false);
            priceFilter = { min: null, max: null };
            loadCategoryProducts(baseUrl);
        });

        \$(document).on('click', '#apply-price', function () {
            if (!\$slider.hasClass('ui-slider')) {
                return;
            }

            var values = \$slider.slider('values');
            priceFilter = { min: values[0], max: values[1] };
            loadCategoryProducts(buildFilterUrl());
        });

        \$(document).on('click', '#reset-price', function () {
            if (!\$slider.hasClass('ui-slider')) {
                return;
            }

            var min = parseInt(\$slider.data('min'), 10) || 0;
            var max = parseInt(\$slider.data('max'), 10) || 0;

            \$slider.slider('values', [min, max]);
            \$('#amount').val('৳' + min + ' - ৳' + max);
            priceFilter = { min: null, max: null };
            loadCategoryProducts(buildFilterUrl());
        });

        window.addEventListener('popstate', function () {
            var url = window.location.href.replace(/[&?]ajax=\\d/, '');
            loadCategoryProducts(url);
        });
        
        updateClearLink();
    });
    //--></script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/blueberry/catalog/view/template/module/filter.twig";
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
        return array (  153 => 67,  135 => 51,  123 => 44,  109 => 36,  104 => 33,  100 => 32,  95 => 30,  91 => 29,  81 => 21,  77 => 20,  71 => 17,  65 => 14,  59 => 10,  55 => 9,  48 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"bb-sidebar-block pt-4\">

\t<div class=\"bb-sidebar-title mb-[20px] flex items-center justify-between\">
\t\t<h3 class=\"font-quicksand text-[18px] tracking-[0.03rem] leading-[1.2] font-bold text-[#3d4750]\">
\t\t\t{{ heading_title }}
\t\t</h3>
\t</div>

\t{% for filter_group in filter_groups %}

\t\t<div class=\"border-b border-solid border-[#eee] mb-[10px] last:border-b-0\">

\t\t\t<h4 class=\"text-[16px] font-semibold text-[#3d4750] mb-[10px]\">
\t\t\t\t{{ filter_group.name }}
\t\t\t</h4>

\t\t\t<div id=\"filter-group-{{ filter_group.filter_group_id }}\">
\t\t\t\t<ul>

\t\t\t\t\t{% for filter in filter_group.filter %}

\t\t\t\t\t\t<li class=\"relative block mb-[8px]\">

\t\t\t\t\t\t\t<label class=\"bb-sidebar-block-item relative flex items-center cursor-pointer\">

\t\t\t\t\t\t\t\t<input
\t\t\t\t\t\t\t\t\t\ttype=\"checkbox\"
\t\t\t\t\t\t\t\t\t\tname=\"filter[]\"
\t\t\t\t\t\t\t\t\t\tvalue=\"{{ filter.filter_id }}\"
\t\t\t\t\t\t\t\t\t\tid=\"input-filter-{{ filter.filter_id }}\"
\t\t\t\t\t\t\t\t\t\tclass=\"mr-3 h-[18px] w-[18px] rounded border-[#ddd]\"
\t\t\t\t\t\t\t\t\t\t{% if filter.filter_id in filter_category %}checked{% endif %}
\t\t\t\t\t\t\t\t>

\t\t\t\t\t\t\t\t<span class=\"text-[#777] text-[14px] leading-[20px] font-normal capitalize\">
                                    {{ filter.name }}
                                </span>

\t\t\t\t\t\t\t</label>

\t\t\t\t\t\t</li>

\t\t\t\t\t{% endfor %}

\t\t\t\t</ul>
\t\t\t</div>

\t\t</div>

\t{% endfor %}

\t<div class=\"text-center\">
        <button
            type=\"button\"
            id=\"button-clear-filters\"
            class=\"hidden bg-red-500 hover:bg-red-600 text-white font-medium py-1 px-4 rounded-lg transition-all duration-300\">
            <i class=\"ri-refresh-line mr-2\"></i>
            Reset
        </button>
    </div>

</div>


<script type=\"text/javascript\"><!--
    \$(document).ready(function () {
        var baseUrl = '{{ action|escape('js') }}';
        var debounceTimer = null;

        // Cache stable selectors once — these elements are never destroyed by
        // the AJAX swap, only #category-products' *contents* are replaced.
        var \$categoryProducts = \$('#category-products');
        var \$toggleControls = \$('input[name^=\"filter\"], #input-sort, #input-limit');
        var \$clearLink = \$('#button-clear-filters');
        var \$slider = \$('#slider-range');

        // Price filter starts from whatever the server already rendered
        // into the slider's data attributes (i.e. the current price_min/
        // price_max query string, if any).
        var sliderValueMin = \$slider.data('value-min');
        var sliderValueMax = \$slider.data('value-max');

        var priceFilter = {
            min: (sliderValueMin !== undefined && sliderValueMin !== '') ? parseInt(sliderValueMin, 10) : null,
            max: (sliderValueMax !== undefined && sliderValueMax !== '') ? parseInt(sliderValueMax, 10) : null
        };

        function loadCategoryProducts(url) {
            var separator = url.indexOf('?') > -1 ? '&' : '?';
            var ajaxUrl = url + separator + 'ajax=1';

            \$categoryProducts.css('opacity', '0.5');
            \$toggleControls.prop('disabled', true);

            \$.ajax({
                url: ajaxUrl,
                type: 'get',
                dataType: 'json',
                success: function (json) {
                    if (json['success']) {
                        \$categoryProducts.html(json['html']);
                        history.pushState({}, '', url);
                    }
                },
                error: function () {
                },
                complete: function () {
                    \$categoryProducts.css('opacity', '1');
                    \$toggleControls.prop('disabled', false);
                    updateClearLink();

                    // Let main.js know the product list markup was replaced
                    // so it can reapply the saved grid/list view state.
                    \$(document).trigger('category:updated');
                }
            });
        }

        function appendParam(url, key, value) {
            var separator = url.indexOf('?') > -1 ? '&' : '?';
            return url + separator + key + '=' + value;
        }

        function buildFilterUrl() {
            var filter = [];
            \$('input[name^=\"filter\"]:checked').each(function () {
                filter.push(this.value);
            });

            var url = baseUrl;

            if (filter.length > 0) {
                url = appendParam(url, 'filter', filter.join(','));
            }

            if (priceFilter.min !== null) {
                url = appendParam(url, 'price_min', priceFilter.min);
            }

            if (priceFilter.max !== null) {
                url = appendParam(url, 'price_max', priceFilter.max);
            }

            return url;
        }

        function updateClearLink() {
            var hasFilters = \$('input[name^=\"filter\"]:checked').length > 0;
            if (hasFilters) {
                \$clearLink.removeClass('hidden');
            } else {
                \$clearLink.addClass('hidden');
            }
        }

        // Delegated bindings — safe even if any of these controls are ever
        // re-rendered inside an AJAX response in the future.
        \$(document).on('change', '#input-sort, #input-limit', function () {
            loadCategoryProducts(this.value);
        });

        \$(document).on('click', '.pagination a', function (e) {
            e.preventDefault();
            loadCategoryProducts(\$(this).attr('href'));
        });

        \$(document).on('change', 'input[name^=\"filter\"]', function () {
            \$('input[name^=\"filter\"][value=\"' + this.value + '\"]').prop('checked', this.checked);

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                loadCategoryProducts(buildFilterUrl());
            }, 300);
        });

        \$(document).on('click', '#button-clear-filters', function () {
            \$('input[name^=\"filter\"]:checked').prop('checked', false);
            priceFilter = { min: null, max: null };
            loadCategoryProducts(baseUrl);
        });

        \$(document).on('click', '#apply-price', function () {
            if (!\$slider.hasClass('ui-slider')) {
                return;
            }

            var values = \$slider.slider('values');
            priceFilter = { min: values[0], max: values[1] };
            loadCategoryProducts(buildFilterUrl());
        });

        \$(document).on('click', '#reset-price', function () {
            if (!\$slider.hasClass('ui-slider')) {
                return;
            }

            var min = parseInt(\$slider.data('min'), 10) || 0;
            var max = parseInt(\$slider.data('max'), 10) || 0;

            \$slider.slider('values', [min, max]);
            \$('#amount').val('৳' + min + ' - ৳' + max);
            priceFilter = { min: null, max: null };
            loadCategoryProducts(buildFilterUrl());
        });

        window.addEventListener('popstate', function () {
            var url = window.location.href.replace(/[&?]ajax=\\d/, '');
            loadCategoryProducts(url);
        });
        
        updateClearLink();
    });
    //--></script>
", "extension/blueberry/catalog/view/template/module/filter.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\module\\filter.twig");
    }
}
