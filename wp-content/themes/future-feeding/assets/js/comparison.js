/**
 * Future Feeding — Interactive Formula & Baby Food Comparison Engine
 */
(function () {
  'use strict';

  function badgeClass(val) {
    var lower = String(val || '').toLowerCase();
    if (lower === 'found' || lower === 'no recall found') return 'fe-badge fe-badge--found';
    if (lower === 'partly') return 'fe-badge fe-badge--partly';
    if (lower === 'recall found') return 'fe-badge fe-badge--alert';
    if (lower.indexOf('not found') !== -1 || lower.indexOf('not yet') !== -1) return 'fe-badge fe-badge--missing';
    return '';
  }

  function initComparison() {
    var dataEl = document.getElementById('fe-comparison-json');
    var root = document.getElementById('fe-comparison-root');
    if (!dataEl || !root) return;

    var data = JSON.parse(dataEl.textContent);
    var products = data.products || [];
    var groups = data.groups || [];
    var filters = data.filters || [];
    var sections = data.sections || [];

    var state = {
      group: groups.length ? groups[0].key : 'all',
      activeFilters: {},
      query: '',
    };

    var groupTabsEl = document.getElementById('fe-comp-groups');
    var filterChipsEl = document.getElementById('fe-comp-filters');
    var searchEl = document.getElementById('fe-comp-search');
    var countEl = document.getElementById('fe-comp-count');
    var tableWrap = document.getElementById('fe-comp-table-wrap');

    if (groupTabsEl && groups.length) {
      groups.forEach(function (g) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'fe-chip' + (state.group === g.key ? ' is-active' : '');
        btn.textContent = g.name;
        btn.addEventListener('click', function () {
          state.group = g.key;
          groupTabsEl.querySelectorAll('.fe-chip').forEach(function (c) {
            c.classList.toggle('is-active', c === btn);
          });
          render();
        });
        groupTabsEl.appendChild(btn);
      });
    }

    if (filterChipsEl && filters.length) {
      filters.forEach(function (f) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'fe-chip';
        btn.textContent = f.label;
        btn.addEventListener('click', function () {
          state.activeFilters[f.key] = !state.activeFilters[f.key];
          btn.classList.toggle('is-active', !!state.activeFilters[f.key]);
          render();
        });
        filterChipsEl.appendChild(btn);
      });
    }

    if (searchEl) {
      searchEl.addEventListener('input', function () {
        state.query = searchEl.value.trim().toLowerCase();
        render();
      });
    }

    function filterProducts() {
      return products.filter(function (p) {
        if (groups.length && state.group !== 'all' && p.group && p.group !== state.group) {
          return false;
        }
        if (state.query) {
          var hay = (p.name + ' ' + (p.brand ? p.brand.name : '')).toLowerCase();
          if (hay.indexOf(state.query) === -1) return false;
        }
        for (var fk in state.activeFilters) {
          if (state.activeFilters[fk]) {
            var valObj = p.values && p.values[fk];
            var disp = valObj ? String(valObj.display || '').toLowerCase() : '';
            if (disp !== 'yes' && disp !== 'found' && disp.indexOf('organic') === -1) {
              return false;
            }
          }
        }
        return true;
      });
    }

    function render() {
      var list = filterProducts();
      if (countEl) {
        countEl.textContent = 'Showing ' + list.length + ' of ' + products.length + ' products';
      }

      if (!list.length) {
        tableWrap.innerHTML = '<div style="padding:36px;text-align:center;">No products match your selected filters.</div>';
        return;
      }

      var html = '<table class="fe-comp-table"><thead><tr><th>Attribute</th>';
      list.forEach(function (p) {
        html += '<th>' + escapeHtml(p.name) + '</th>';
      });
      html += '</tr></thead><tbody>';

      sections.forEach(function (sec) {
        html += '<tr class="fe-comp-section-row"><td colspan="' + (list.length + 1) + '">' + escapeHtml(sec.label) + '</td></tr>';
        (sec.attributes || []).forEach(function (attr) {
          html += '<tr><td>' + escapeHtml(attr.label) + '</td>';
          list.forEach(function (p) {
            var v = p.values && p.values[attr.key];
            var disp = v && v.display ? v.display : '—';
            var cls = badgeClass(disp);
            if (cls) {
              html += '<td><span class="' + cls + '">' + escapeHtml(disp) + '</span></td>';
            } else {
              html += '<td>' + escapeHtml(disp) + '</td>';
            }
          });
          html += '</tr>';
        });
      });

      html += '</tbody></table>';
      tableWrap.innerHTML = html;
    }

    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    render();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initComparison);
  } else {
    initComparison();
  }
})();
