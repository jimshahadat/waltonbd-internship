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

/* extension/waltonbd_eta/admin/view/template/eta/eta_tab.twig */
class __TwigTemplate_fcd93a95f42c9932e0f323d4aef126b5b751e7abb45ce17aad932485e614c64f extends Template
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
        yield "<div id=\"tab-eta-history\" class=\"tab-pane\"
     data-product-id=\"";
        // line 2
        yield ($context["product_id"] ?? null);
        yield "\"
     data-list-url=\"";
        // line 3
        yield ($context["list_url"] ?? null);
        yield "\"
     data-add-url=\"";
        // line 4
        yield ($context["add_url"] ?? null);
        yield "\">

  ";
        // line 7
        yield "  <div id=\"eta-alert\" class=\"mb-3\"></div>

  <h4 class=\"mb-3\">";
        // line 9
        yield ($context["text_eta_history"] ?? null);
        yield "</h4>

  ";
        // line 12
        yield "  <div class=\"table-responsive mb-2\">
    <table class=\"table table-bordered table-hover\" id=\"eta-history-table\">
      <thead>
        <tr>
          <td class=\"text-center\" style=\"width:50px;\">";
        // line 16
        yield ($context["column_sl"] ?? null);
        yield "</td>
          <td>";
        // line 17
        yield ($context["column_model_manager"] ?? null);
        yield "</td>
          <td>";
        // line 18
        yield ($context["column_inform_by"] ?? null);
        yield "</td>
          <td>";
        // line 19
        yield ($context["column_reason"] ?? null);
        yield "</td>
          <td>";
        // line 20
        yield ($context["column_eta_visibility"] ?? null);
        yield "</td>
          <td>";
        // line 21
        yield ($context["column_eta_date"] ?? null);
        yield "</td>
          <td>";
        // line 22
        yield ($context["column_eta_status"] ?? null);
        yield "</td>
          <td>";
        // line 23
        yield ($context["column_updated_by"] ?? null);
        yield "</td>
        </tr>
      </thead>
      <tbody id=\"eta-history-body\">
        <tr><td class=\"text-center\" colspan=\"8\"><i class=\"fa-solid fa-spinner fa-spin\"></i></td></tr>
      </tbody>
    </table>
  </div>

  ";
        // line 33
        yield "  <div id=\"eta-pagination\" class=\"d-flex justify-content-between align-items-center mb-4\">
    <div id=\"eta-page-info\" class=\"text-muted small\"></div>
    <div id=\"eta-page-nav\"></div>
  </div>

  ";
        // line 39
        yield "  <fieldset>
    <legend>";
        // line 40
        yield ($context["button_add_eta"] ?? null);
        yield "</legend>

    <div class=\"row\">
      <div class=\"col-md-6\">
        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">";
        // line 45
        yield ($context["eta_title_label"] ?? null);
        yield "</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"eta-title\" class=\"form-control\" placeholder=\"";
        // line 47
        yield ($context["eta_title_label"] ?? null);
        yield "\"/>
            <div class=\"eta-error text-danger small\" data-for=\"eta_title\" data-label=\"";
        // line 48
        yield ($context["eta_title_label"] ?? null);
        yield "\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">";
        // line 53
        yield ($context["eta_entry_model_manager_label"] ?? null);
        yield "</label>
          <div class=\"col-sm-8\">
            <select id=\"eta-model-manager\" class=\"form-select\">
              <option value=\"\">";
        // line 56
        yield ($context["text_select"] ?? null);
        yield "</option>
              ";
        // line 57
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["managers"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["m"]) {
            // line 58
            yield "                <option value=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["m"], "name", [], "any", false, false, false, 58);
            yield "\">";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["m"], "name", [], "any", false, false, false, 58);
            yield "</option>
              ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['m'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 60
        yield "            </select>
            <div class=\"eta-error text-danger small\" data-for=\"eta_model_manager\" data-label=\"";
        // line 61
        yield ($context["eta_entry_model_manager_label"] ?? null);
        yield "\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">";
        // line 66
        yield ($context["eta_inform_by_label"] ?? null);
        yield "</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"eta-inform-by\" class=\"form-control\" placeholder=\"";
        // line 68
        yield ($context["eta_inform_by_label"] ?? null);
        yield "\"/>
            <div class=\"eta-error text-danger small\" data-for=\"eta_inform_by\" data-label=\"";
        // line 69
        yield ($context["eta_inform_by_label"] ?? null);
        yield "\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">";
        // line 74
        yield ($context["eta_proposed_by_label"] ?? null);
        yield "</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"eta-proposed-by\" class=\"form-control\" placeholder=\"";
        // line 76
        yield ($context["eta_proposed_by_label"] ?? null);
        yield "\"/>
            <div class=\"eta-error text-danger small\" data-for=\"eta_proposed_by\" data-label=\"";
        // line 77
        yield ($context["eta_proposed_by_label"] ?? null);
        yield "\"></div>
          </div>
        </div>

        <div class=\"row mb-3\">
          <label class=\"col-sm-4 col-form-label\">";
        // line 82
        yield ($context["eta_visibility_label"] ?? null);
        yield "</label>
          <div class=\"col-sm-8\">
            <select id=\"eta-visibility\" class=\"form-select\">
              ";
        // line 85
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["visibility_options"] ?? null));
        foreach ($context['_seq'] as $context["val"] => $context["label"]) {
            // line 86
            yield "                <option value=\"";
            yield $context["val"];
            yield "\">";
            yield $context["label"];
            yield "</option>
              ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['val'], $context['label'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 88
        yield "            </select>
          </div>
        </div>

        <div class=\"row mb-3\">
          <label class=\"col-sm-4 col-form-label\">";
        // line 93
        yield ($context["eta_status_label"] ?? null);
        yield "</label>
          <div class=\"col-sm-8\">
            <select id=\"eta-status\" class=\"form-select\">
              ";
        // line 96
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["status_options"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["s"]) {
            // line 97
            yield "                <option value=\"";
            yield $context["s"];
            yield "\">";
            yield $context["s"];
            yield "</option>
              ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['s'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 99
        yield "            </select>
          </div>
        </div>
      </div>

      <div class=\"col-md-6\">
        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">";
        // line 106
        yield ($context["eta_date_label"] ?? null);
        yield "</label>
          <div class=\"col-sm-8\">
            <input type=\"date\" id=\"eta-date\" class=\"form-control bg-light\" disabled/>
            <div class=\"text-muted small mt-1\"><i class=\"fa-solid fa-circle-info me-1\"></i>Auto-filled from last Milestone Finish Date.</div>
            <div class=\"eta-error text-danger small\" data-for=\"eta_date\" data-label=\"";
        // line 110
        yield ($context["eta_date_label"] ?? null);
        yield "\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">";
        // line 115
        yield ($context["eta_mode_label"] ?? null);
        yield "</label>
          <div class=\"col-sm-8\">
            <select id=\"eta-mode\" class=\"form-select\">
              <option value=\"\">";
        // line 118
        yield ($context["text_select"] ?? null);
        yield "</option>
              ";
        // line 119
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["mode_options"] ?? null));
        foreach ($context['_seq'] as $context["val"] => $context["label"]) {
            // line 120
            yield "                <option value=\"";
            yield $context["val"];
            yield "\">";
            yield $context["label"];
            yield "</option>
              ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['val'], $context['label'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 122
        yield "            </select>
            <div class=\"eta-error text-danger small\" data-for=\"eta_mode\" data-label=\"";
        // line 123
        yield ($context["eta_mode_label"] ?? null);
        yield "\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">";
        // line 128
        yield ($context["eta_price_range_label"] ?? null);
        yield "</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"eta-price-range\" class=\"form-control\" placeholder=\"";
        // line 130
        yield ($context["eta_price_range_label"] ?? null);
        yield "\"/>
            <div class=\"eta-error text-danger small\" data-for=\"eta_price_range\" data-label=\"";
        // line 131
        yield ($context["eta_price_range_label"] ?? null);
        yield "\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">";
        // line 136
        yield ($context["eta_reference_sample_label"] ?? null);
        yield "</label>
          <div class=\"col-sm-8\">
            <textarea id=\"eta-reference-sample\" rows=\"2\" class=\"form-control\" placeholder=\"";
        // line 138
        yield ($context["eta_reference_sample_label"] ?? null);
        yield "\"></textarea>
            <div class=\"eta-error text-danger small\" data-for=\"eta_reference_sample\" data-label=\"";
        // line 139
        yield ($context["eta_reference_sample_label"] ?? null);
        yield "\"></div>
          </div>
        </div>
      </div>
    </div>

    ";
        // line 146
        yield "    ";
        $context["areas"] = ["eta_description" =>         // line 147
($context["eta_description_label"] ?? null), "eta_manufacturing_parts" =>         // line 148
($context["eta_manufacturing_parts_label"] ?? null), "eta_import_parts" =>         // line 149
($context["eta_import_parts_label"] ?? null), "eta_local_parts" =>         // line 150
($context["eta_local_parts_label"] ?? null), "eta_additional_note" =>         // line 151
($context["eta_additional_note_label"] ?? null), "eta_reason" =>         // line 152
($context["eta_reason_label"] ?? null)];
        // line 154
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["areas"] ?? null));
        foreach ($context['_seq'] as $context["key"] => $context["label"]) {
            // line 155
            yield "      <div class=\"row mb-3 required\">
        <label class=\"col-sm-2 col-form-label\">";
            // line 156
            yield $context["label"];
            yield "</label>
        <div class=\"col-sm-10\">
          <textarea id=\"";
            // line 158
            yield Twig\Extension\CoreExtension::replace($context["key"], ["_" => "-"]);
            yield "\" rows=\"2\" class=\"form-control\" placeholder=\"";
            yield $context["label"];
            yield "\"></textarea>
          <div class=\"eta-error text-danger small\" data-for=\"";
            // line 159
            yield $context["key"];
            yield "\" data-label=\"";
            yield $context["label"];
            yield "\"></div>
        </div>
      </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['key'], $context['label'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 163
        yield "
    <div class=\"text-end\">
      <button type=\"button\" id=\"eta-add-btn\" class=\"btn btn-primary\"><i class=\"fa-solid fa-plus\"></i> ";
        // line 165
        yield ($context["button_add_eta"] ?? null);
        yield "</button>
    </div>
  </fieldset>
</div>

<script type=\"text/javascript\">
(function () {
    var pane = document.getElementById('tab-eta-history');
    if (!pane || pane.dataset.etaBound === '1') { return; }
    pane.dataset.etaBound = '1';

    var listUrl    = pane.dataset.listUrl;
    var addUrl     = pane.dataset.addUrl;
    var productId  = pane.dataset.productId;
    var PAGE_SIZE  = 10;
    var allHistory = [];
    var currentPage = 1;

    var fieldIds = {
        eta_title: 'eta-title',
        eta_model_manager: 'eta-model-manager',
        eta_inform_by: 'eta-inform-by',
        eta_proposed_by: 'eta-proposed-by',
        eta_visibility: 'eta-visibility',
        eta_status: 'eta-status',
        eta_date: 'eta-date',
        eta_mode: 'eta-mode',
        eta_price_range: 'eta-price-range',
        eta_reference_sample: 'eta-reference-sample',
        eta_description: 'eta-description',
        eta_manufacturing_parts: 'eta-manufacturing-parts',
        eta_import_parts: 'eta-import-parts',
        eta_local_parts: 'eta-local-parts',
        eta_additional_note: 'eta-additional-note',
        eta_reason: 'eta-reason'
    };

    function esc(s) {
        return (s === null || s === undefined) ? '' : String(s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function clearErrors() {
        pane.querySelectorAll('.eta-error').forEach(function (el) { el.textContent = ''; });
    }

    /* ---- Pagination ---- */
    function renderPage(page) {
        currentPage = page;
        var total   = allHistory.length;
        var pages   = Math.ceil(total / PAGE_SIZE) || 1;
        var start   = (page - 1) * PAGE_SIZE;
        var slice   = allHistory.slice(start, start + PAGE_SIZE);
        var body    = document.getElementById('eta-history-body');

        if (!slice.length) {
            body.innerHTML = '<tr><td class=\"text-center\" colspan=\"8\">-</td></tr>';
        } else {
            var rows = '';
            slice.forEach(function (v, i) {
                var sl  = start + i + 1;
                var vis = (String(v.eta_visibility) === '1') ? 'Show' : 'Hide';
                var upd = ((v.firstname || '') + ' ' + (v.lastname || '')).trim() || esc(v.updated_by);
                rows += '<tr>'
                    + '<td class=\"text-center\">' + sl + '</td>'
                    + '<td>' + esc(v.model_manager) + '</td>'
                    + '<td>' + esc(v.inform_by) + '</td>'
                    + '<td>' + esc(v.reason) + '</td>'
                    + '<td>' + vis + '</td>'
                    + '<td>' + esc(v.eta_date_format) + '</td>'
                    + '<td>' + esc(v.eta_status) + '</td>'
                    + '<td>' + esc(upd) + '<br>' + esc(v.created_at) + '</td>'
                    + '</tr>';
            });
            body.innerHTML = rows;
        }

        /* page info */
        var from = total ? start + 1 : 0;
        var to   = Math.min(start + PAGE_SIZE, total);
        document.getElementById('eta-page-info').textContent =
            'Showing ' + from + ' to ' + to + ' of ' + total + ' (' + pages + ' Page' + (pages !== 1 ? 's' : '') + ')';

        /* nav buttons */
        var nav = '';
        if (pages > 1) {
            nav += '<ul class=\"pagination pagination-sm mb-0\">';
            nav += '<li class=\"page-item' + (page <= 1 ? ' disabled' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + (page - 1) + '\">&laquo;</a></li>';
            for (var p = 1; p <= pages; p++) {
                nav += '<li class=\"page-item' + (p === page ? ' active' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + p + '\">' + p + '</a></li>';
            }
            nav += '<li class=\"page-item' + (page >= pages ? ' disabled' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + (page + 1) + '\">&raquo;</a></li>';
            nav += '</ul>';
        }
        document.getElementById('eta-page-nav').innerHTML = nav;
    }

    document.getElementById('eta-pagination').addEventListener('click', function (e) {
        var a = e.target.closest('a[data-p]');
        if (!a) return;
        e.preventDefault();
        var p = parseInt(a.dataset.p, 10);
        var pages = Math.ceil(allHistory.length / PAGE_SIZE) || 1;
        if (p >= 1 && p <= pages) { renderPage(p); }
    });

    /* ---- Auto-fill from most recent entry (DESC order, so index 0 = newest) ---- */
    function autofill(histories) {
        if (!histories || !histories.length) { return; }
        var last = histories[0];
        function set(id, val) { var el = document.getElementById(id); if (el) { el.value = (val === null || val === undefined) ? '' : val; } }
        set('eta-title',               last.title);
        set('eta-model-manager',       last.model_manager);
        set('eta-inform-by',           last.inform_by);
        set('eta-proposed-by',         last.proposed_by);
        set('eta-visibility',          String(last.eta_visibility));
        set('eta-status',              last.eta_status);
        // eta-date is controlled by the Milestone tab (last milestone finish date) — skip autofill.
        set('eta-mode',                last.eta_mode);
        set('eta-price-range',         last.eta_price_range);
        set('eta-reference-sample',    last.eta_reference_sample);
        set('eta-manufacturing-parts', last.eta_manufacturing_parts);
        set('eta-description',         last.eta_description);
        set('eta-import-parts',        last.eta_import_parts);
        set('eta-local-parts',         last.eta_local_parts);
        set('eta-additional-note',     last.eta_additional_note);
        set('eta-reason',              last.reason);
    }

    function loadHistory(fill) {
        fetch(listUrl + '&product_id=' + encodeURIComponent(productId), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            allHistory = json.histories || [];
            renderPage(1);
            if (fill) { autofill(allHistory); }
        })
        .catch(function () {});
    }

    /* ---- Alert (top-right close) ---- */
    function showAlert(type, msg) {
        document.getElementById('eta-alert').innerHTML =
            '<div class=\"alert alert-' + type + ' d-flex justify-content-between align-items-start\">'
            + '<span><i class=\"fa-solid fa-circle-info me-2\"></i>' + esc(msg) + '</span>'
            + '<button type=\"button\" class=\"btn-close ms-3 flex-shrink-0\" data-bs-dismiss=\"alert\"></button>'
            + '</div>';
    }

    /* ---- Add ETA ---- */
    document.getElementById('eta-add-btn').addEventListener('click', function () {
        clearErrors();
        var body = new FormData();
        body.append('product_id', productId);
        Object.keys(fieldIds).forEach(function (name) {
            var el = document.getElementById(fieldIds[name]);
            body.append(name, el ? el.value : '');
        });

        fetch(addUrl, { method: 'POST', body: body, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (json.error) {
                Object.keys(json.error).forEach(function (key) {
                    if (key === 'warning') { showAlert('danger', json.error[key]); return; }
                    var box = pane.querySelector('.eta-error[data-for=\"' + key + '\"]');
                    if (box) {
                        var label = box.getAttribute('data-label') || key;
                        box.textContent = label + ' Required';
                    }
                });
                return;
            }
            if (json.success) {
                showAlert('success', json.success);
                allHistory = json.histories || [];
                renderPage(allHistory.length > 0 ? Math.ceil(allHistory.length / PAGE_SIZE) : 1);
                autofill(allHistory);
            }
        })
        .catch(function () {});
    });

    /* ---- Init ---- */
    function init() { loadHistory(true); }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/waltonbd_eta/admin/view/template/eta/eta_tab.twig";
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
        return array (  406 => 165,  402 => 163,  390 => 159,  384 => 158,  379 => 156,  376 => 155,  371 => 154,  369 => 152,  368 => 151,  367 => 150,  366 => 149,  365 => 148,  364 => 147,  362 => 146,  353 => 139,  349 => 138,  344 => 136,  336 => 131,  332 => 130,  327 => 128,  319 => 123,  316 => 122,  305 => 120,  301 => 119,  297 => 118,  291 => 115,  283 => 110,  276 => 106,  267 => 99,  256 => 97,  252 => 96,  246 => 93,  239 => 88,  228 => 86,  224 => 85,  218 => 82,  210 => 77,  206 => 76,  201 => 74,  193 => 69,  189 => 68,  184 => 66,  176 => 61,  173 => 60,  162 => 58,  158 => 57,  154 => 56,  148 => 53,  140 => 48,  136 => 47,  131 => 45,  123 => 40,  120 => 39,  113 => 33,  101 => 23,  97 => 22,  93 => 21,  89 => 20,  85 => 19,  81 => 18,  77 => 17,  73 => 16,  67 => 12,  62 => 9,  58 => 7,  53 => 4,  49 => 3,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div id=\"tab-eta-history\" class=\"tab-pane\"
     data-product-id=\"{{ product_id }}\"
     data-list-url=\"{{ list_url }}\"
     data-add-url=\"{{ add_url }}\">

  {# ---------- alert (top-right close button via d-flex) ---------- #}
  <div id=\"eta-alert\" class=\"mb-3\"></div>

  <h4 class=\"mb-3\">{{ text_eta_history }}</h4>

  {# ---------- history table + pagination (filled by JS) ---------- #}
  <div class=\"table-responsive mb-2\">
    <table class=\"table table-bordered table-hover\" id=\"eta-history-table\">
      <thead>
        <tr>
          <td class=\"text-center\" style=\"width:50px;\">{{ column_sl }}</td>
          <td>{{ column_model_manager }}</td>
          <td>{{ column_inform_by }}</td>
          <td>{{ column_reason }}</td>
          <td>{{ column_eta_visibility }}</td>
          <td>{{ column_eta_date }}</td>
          <td>{{ column_eta_status }}</td>
          <td>{{ column_updated_by }}</td>
        </tr>
      </thead>
      <tbody id=\"eta-history-body\">
        <tr><td class=\"text-center\" colspan=\"8\"><i class=\"fa-solid fa-spinner fa-spin\"></i></td></tr>
      </tbody>
    </table>
  </div>

  {# ---------- pagination ---------- #}
  <div id=\"eta-pagination\" class=\"d-flex justify-content-between align-items-center mb-4\">
    <div id=\"eta-page-info\" class=\"text-muted small\"></div>
    <div id=\"eta-page-nav\"></div>
  </div>

  {# ---------- entry form ---------- #}
  <fieldset>
    <legend>{{ button_add_eta }}</legend>

    <div class=\"row\">
      <div class=\"col-md-6\">
        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">{{ eta_title_label }}</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"eta-title\" class=\"form-control\" placeholder=\"{{ eta_title_label }}\"/>
            <div class=\"eta-error text-danger small\" data-for=\"eta_title\" data-label=\"{{ eta_title_label }}\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">{{ eta_entry_model_manager_label }}</label>
          <div class=\"col-sm-8\">
            <select id=\"eta-model-manager\" class=\"form-select\">
              <option value=\"\">{{ text_select }}</option>
              {% for m in managers %}
                <option value=\"{{ m.name }}\">{{ m.name }}</option>
              {% endfor %}
            </select>
            <div class=\"eta-error text-danger small\" data-for=\"eta_model_manager\" data-label=\"{{ eta_entry_model_manager_label }}\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">{{ eta_inform_by_label }}</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"eta-inform-by\" class=\"form-control\" placeholder=\"{{ eta_inform_by_label }}\"/>
            <div class=\"eta-error text-danger small\" data-for=\"eta_inform_by\" data-label=\"{{ eta_inform_by_label }}\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">{{ eta_proposed_by_label }}</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"eta-proposed-by\" class=\"form-control\" placeholder=\"{{ eta_proposed_by_label }}\"/>
            <div class=\"eta-error text-danger small\" data-for=\"eta_proposed_by\" data-label=\"{{ eta_proposed_by_label }}\"></div>
          </div>
        </div>

        <div class=\"row mb-3\">
          <label class=\"col-sm-4 col-form-label\">{{ eta_visibility_label }}</label>
          <div class=\"col-sm-8\">
            <select id=\"eta-visibility\" class=\"form-select\">
              {% for val, label in visibility_options %}
                <option value=\"{{ val }}\">{{ label }}</option>
              {% endfor %}
            </select>
          </div>
        </div>

        <div class=\"row mb-3\">
          <label class=\"col-sm-4 col-form-label\">{{ eta_status_label }}</label>
          <div class=\"col-sm-8\">
            <select id=\"eta-status\" class=\"form-select\">
              {% for s in status_options %}
                <option value=\"{{ s }}\">{{ s }}</option>
              {% endfor %}
            </select>
          </div>
        </div>
      </div>

      <div class=\"col-md-6\">
        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">{{ eta_date_label }}</label>
          <div class=\"col-sm-8\">
            <input type=\"date\" id=\"eta-date\" class=\"form-control bg-light\" disabled/>
            <div class=\"text-muted small mt-1\"><i class=\"fa-solid fa-circle-info me-1\"></i>Auto-filled from last Milestone Finish Date.</div>
            <div class=\"eta-error text-danger small\" data-for=\"eta_date\" data-label=\"{{ eta_date_label }}\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">{{ eta_mode_label }}</label>
          <div class=\"col-sm-8\">
            <select id=\"eta-mode\" class=\"form-select\">
              <option value=\"\">{{ text_select }}</option>
              {% for val, label in mode_options %}
                <option value=\"{{ val }}\">{{ label }}</option>
              {% endfor %}
            </select>
            <div class=\"eta-error text-danger small\" data-for=\"eta_mode\" data-label=\"{{ eta_mode_label }}\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">{{ eta_price_range_label }}</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"eta-price-range\" class=\"form-control\" placeholder=\"{{ eta_price_range_label }}\"/>
            <div class=\"eta-error text-danger small\" data-for=\"eta_price_range\" data-label=\"{{ eta_price_range_label }}\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">{{ eta_reference_sample_label }}</label>
          <div class=\"col-sm-8\">
            <textarea id=\"eta-reference-sample\" rows=\"2\" class=\"form-control\" placeholder=\"{{ eta_reference_sample_label }}\"></textarea>
            <div class=\"eta-error text-danger small\" data-for=\"eta_reference_sample\" data-label=\"{{ eta_reference_sample_label }}\"></div>
          </div>
        </div>
      </div>
    </div>

    {# full-width textareas #}
    {% set areas = {
      'eta_description': eta_description_label,
      'eta_manufacturing_parts': eta_manufacturing_parts_label,
      'eta_import_parts': eta_import_parts_label,
      'eta_local_parts': eta_local_parts_label,
      'eta_additional_note': eta_additional_note_label,
      'eta_reason': eta_reason_label
    } %}
    {% for key, label in areas %}
      <div class=\"row mb-3 required\">
        <label class=\"col-sm-2 col-form-label\">{{ label }}</label>
        <div class=\"col-sm-10\">
          <textarea id=\"{{ key|replace({'_': '-'}) }}\" rows=\"2\" class=\"form-control\" placeholder=\"{{ label }}\"></textarea>
          <div class=\"eta-error text-danger small\" data-for=\"{{ key }}\" data-label=\"{{ label }}\"></div>
        </div>
      </div>
    {% endfor %}

    <div class=\"text-end\">
      <button type=\"button\" id=\"eta-add-btn\" class=\"btn btn-primary\"><i class=\"fa-solid fa-plus\"></i> {{ button_add_eta }}</button>
    </div>
  </fieldset>
</div>

<script type=\"text/javascript\">
(function () {
    var pane = document.getElementById('tab-eta-history');
    if (!pane || pane.dataset.etaBound === '1') { return; }
    pane.dataset.etaBound = '1';

    var listUrl    = pane.dataset.listUrl;
    var addUrl     = pane.dataset.addUrl;
    var productId  = pane.dataset.productId;
    var PAGE_SIZE  = 10;
    var allHistory = [];
    var currentPage = 1;

    var fieldIds = {
        eta_title: 'eta-title',
        eta_model_manager: 'eta-model-manager',
        eta_inform_by: 'eta-inform-by',
        eta_proposed_by: 'eta-proposed-by',
        eta_visibility: 'eta-visibility',
        eta_status: 'eta-status',
        eta_date: 'eta-date',
        eta_mode: 'eta-mode',
        eta_price_range: 'eta-price-range',
        eta_reference_sample: 'eta-reference-sample',
        eta_description: 'eta-description',
        eta_manufacturing_parts: 'eta-manufacturing-parts',
        eta_import_parts: 'eta-import-parts',
        eta_local_parts: 'eta-local-parts',
        eta_additional_note: 'eta-additional-note',
        eta_reason: 'eta-reason'
    };

    function esc(s) {
        return (s === null || s === undefined) ? '' : String(s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function clearErrors() {
        pane.querySelectorAll('.eta-error').forEach(function (el) { el.textContent = ''; });
    }

    /* ---- Pagination ---- */
    function renderPage(page) {
        currentPage = page;
        var total   = allHistory.length;
        var pages   = Math.ceil(total / PAGE_SIZE) || 1;
        var start   = (page - 1) * PAGE_SIZE;
        var slice   = allHistory.slice(start, start + PAGE_SIZE);
        var body    = document.getElementById('eta-history-body');

        if (!slice.length) {
            body.innerHTML = '<tr><td class=\"text-center\" colspan=\"8\">-</td></tr>';
        } else {
            var rows = '';
            slice.forEach(function (v, i) {
                var sl  = start + i + 1;
                var vis = (String(v.eta_visibility) === '1') ? 'Show' : 'Hide';
                var upd = ((v.firstname || '') + ' ' + (v.lastname || '')).trim() || esc(v.updated_by);
                rows += '<tr>'
                    + '<td class=\"text-center\">' + sl + '</td>'
                    + '<td>' + esc(v.model_manager) + '</td>'
                    + '<td>' + esc(v.inform_by) + '</td>'
                    + '<td>' + esc(v.reason) + '</td>'
                    + '<td>' + vis + '</td>'
                    + '<td>' + esc(v.eta_date_format) + '</td>'
                    + '<td>' + esc(v.eta_status) + '</td>'
                    + '<td>' + esc(upd) + '<br>' + esc(v.created_at) + '</td>'
                    + '</tr>';
            });
            body.innerHTML = rows;
        }

        /* page info */
        var from = total ? start + 1 : 0;
        var to   = Math.min(start + PAGE_SIZE, total);
        document.getElementById('eta-page-info').textContent =
            'Showing ' + from + ' to ' + to + ' of ' + total + ' (' + pages + ' Page' + (pages !== 1 ? 's' : '') + ')';

        /* nav buttons */
        var nav = '';
        if (pages > 1) {
            nav += '<ul class=\"pagination pagination-sm mb-0\">';
            nav += '<li class=\"page-item' + (page <= 1 ? ' disabled' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + (page - 1) + '\">&laquo;</a></li>';
            for (var p = 1; p <= pages; p++) {
                nav += '<li class=\"page-item' + (p === page ? ' active' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + p + '\">' + p + '</a></li>';
            }
            nav += '<li class=\"page-item' + (page >= pages ? ' disabled' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + (page + 1) + '\">&raquo;</a></li>';
            nav += '</ul>';
        }
        document.getElementById('eta-page-nav').innerHTML = nav;
    }

    document.getElementById('eta-pagination').addEventListener('click', function (e) {
        var a = e.target.closest('a[data-p]');
        if (!a) return;
        e.preventDefault();
        var p = parseInt(a.dataset.p, 10);
        var pages = Math.ceil(allHistory.length / PAGE_SIZE) || 1;
        if (p >= 1 && p <= pages) { renderPage(p); }
    });

    /* ---- Auto-fill from most recent entry (DESC order, so index 0 = newest) ---- */
    function autofill(histories) {
        if (!histories || !histories.length) { return; }
        var last = histories[0];
        function set(id, val) { var el = document.getElementById(id); if (el) { el.value = (val === null || val === undefined) ? '' : val; } }
        set('eta-title',               last.title);
        set('eta-model-manager',       last.model_manager);
        set('eta-inform-by',           last.inform_by);
        set('eta-proposed-by',         last.proposed_by);
        set('eta-visibility',          String(last.eta_visibility));
        set('eta-status',              last.eta_status);
        // eta-date is controlled by the Milestone tab (last milestone finish date) — skip autofill.
        set('eta-mode',                last.eta_mode);
        set('eta-price-range',         last.eta_price_range);
        set('eta-reference-sample',    last.eta_reference_sample);
        set('eta-manufacturing-parts', last.eta_manufacturing_parts);
        set('eta-description',         last.eta_description);
        set('eta-import-parts',        last.eta_import_parts);
        set('eta-local-parts',         last.eta_local_parts);
        set('eta-additional-note',     last.eta_additional_note);
        set('eta-reason',              last.reason);
    }

    function loadHistory(fill) {
        fetch(listUrl + '&product_id=' + encodeURIComponent(productId), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            allHistory = json.histories || [];
            renderPage(1);
            if (fill) { autofill(allHistory); }
        })
        .catch(function () {});
    }

    /* ---- Alert (top-right close) ---- */
    function showAlert(type, msg) {
        document.getElementById('eta-alert').innerHTML =
            '<div class=\"alert alert-' + type + ' d-flex justify-content-between align-items-start\">'
            + '<span><i class=\"fa-solid fa-circle-info me-2\"></i>' + esc(msg) + '</span>'
            + '<button type=\"button\" class=\"btn-close ms-3 flex-shrink-0\" data-bs-dismiss=\"alert\"></button>'
            + '</div>';
    }

    /* ---- Add ETA ---- */
    document.getElementById('eta-add-btn').addEventListener('click', function () {
        clearErrors();
        var body = new FormData();
        body.append('product_id', productId);
        Object.keys(fieldIds).forEach(function (name) {
            var el = document.getElementById(fieldIds[name]);
            body.append(name, el ? el.value : '');
        });

        fetch(addUrl, { method: 'POST', body: body, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (json.error) {
                Object.keys(json.error).forEach(function (key) {
                    if (key === 'warning') { showAlert('danger', json.error[key]); return; }
                    var box = pane.querySelector('.eta-error[data-for=\"' + key + '\"]');
                    if (box) {
                        var label = box.getAttribute('data-label') || key;
                        box.textContent = label + ' Required';
                    }
                });
                return;
            }
            if (json.success) {
                showAlert('success', json.success);
                allHistory = json.histories || [];
                renderPage(allHistory.length > 0 ? Math.ceil(allHistory.length / PAGE_SIZE) : 1);
                autofill(allHistory);
            }
        })
        .catch(function () {});
    });

    /* ---- Init ---- */
    function init() { loadHistory(true); }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
", "extension/waltonbd_eta/admin/view/template/eta/eta_tab.twig", "C:\\xampp\\htdocs\\final-demo\\extension\\waltonbd_eta\\admin\\view\\template\\eta\\eta_tab.twig");
    }
}
