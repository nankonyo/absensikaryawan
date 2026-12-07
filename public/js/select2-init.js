(function () {
    if (window.__rstSelect2Ready) {
        return;
    }
    window.__rstSelect2Ready = true;

    var SELECT2_CSS = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css';
    var SELECT2_JS = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
    var JQUERY_JS = 'https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js';

    var optionsUrl = window.rstSelect2OptionsUrl || '';
    var select2Promise = null;

    var ajaxTypes = {
        user_id: 'users',
        project_id: 'projects',
        role_id: 'roles',
        department_id: 'departments',
        unit_id: 'units',
        position_id: 'positions',
        branch_id: 'branches',
        leave_type_id: 'leave_types',
        attendance_reason_id: 'attendance_reasons',
        office_location_id: 'office_locations',
        asset_id: 'assets',
        client_id: 'clients',
        vendor_id: 'vendors',
        contract_id: 'contracts',
    };

    function loadScript(src) {
        return new Promise(function (resolve, reject) {
            var existing = document.querySelector('script[data-rst-src="' + src + '"]');
            if (existing) {
                existing.addEventListener('load', resolve);
                existing.addEventListener('error', reject);
                return;
            }

            var script = document.createElement('script');
            script.src = src;
            script.defer = true;
            script.dataset.rstSrc = src;
            script.onload = resolve;
            script.onerror = reject;
            document.head.appendChild(script);
        });
    }

    function loadStyle(href) {
        if (document.querySelector('link[data-rst-href="' + href + '"]')) {
            return;
        }

        var link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = href;
        link.dataset.rstHref = href;
        document.head.appendChild(link);
    }

    function ensureJQuery() {
        if (window.jQuery && window.jQuery.fn) {
            return Promise.resolve();
        }

        return loadScript(JQUERY_JS);
    }

    function ensureSelect2() {
        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
            return Promise.resolve();
        }

        if (select2Promise) {
            return select2Promise;
        }

        loadStyle(SELECT2_CSS);
        select2Promise = loadScript(SELECT2_JS);

        return select2Promise;
    }

    function ajaxUrlFor(select) {
        if (select.dataset.ajaxUrl) {
            return select.dataset.ajaxUrl;
        }

        var type = select.dataset.ajaxType || ajaxTypes[select.name];

        if (!type || !optionsUrl) {
            return null;
        }

        return optionsUrl + (optionsUrl.indexOf('?') === -1 ? '?' : '&') + 'type=' + encodeURIComponent(type);
    }

    function syncDisabled(select, $el) {
        var disabled = select.disabled;

        if ($el.prop('disabled') !== disabled) {
            $el.prop('disabled', disabled).trigger('change.select2');
        }
    }

    function initSelect(select) {
        var $ = window.jQuery;

        if (!$, !$.fn || !$.fn.select2) {
            return;
        }

        if (select.dataset.noSelect2 !== undefined || select.dataset.select2Ready === '1') {
            return;
        }

        if (select.closest('[data-no-select2]')) {
            return;
        }

        var $el = $(select);

        if ($el.hasClass('select2-hidden-accessible')) {
            select.dataset.select2Ready = '1';
            return;
        }

        var firstOption = select.options.length ? select.options[0] : null;
        var placeholder = select.dataset.placeholder
            || (firstOption && firstOption.value === '' ? firstOption.text : (select.getAttribute('aria-label') || 'Pilih...'));
        var ajaxUrl = ajaxUrlFor(select);
        var width = /(^|\s)w-full(\s|$)/.test(select.className) ? '100%' : 'resolve';
        var allowClear = !select.required && !select.multiple;
        var sizeClasses = [];

        if (/(^|\s)rounded-lg(\s|$)/.test(select.className)) {
            sizeClasses.push('rst-s2-rounded-lg');
        } else if (/(^|\s)rounded-md(\s|$)/.test(select.className)) {
            sizeClasses.push('rst-s2-rounded-md');
        } else {
            sizeClasses.push('rst-s2-rounded-xl');
        }

        if (/(^|\s)py-2\.5(\s|$)/.test(select.className)) {
            sizeClasses.push('rst-s2-tall');
        } else if (/(^|\s)py-1\.5(\s|$)/.test(select.className)) {
            sizeClasses.push('rst-s2-compact');
        }

        var config = {
            width: width,
            containerCssClass: sizeClasses.join(' '),
            placeholder: placeholder,
            allowClear: allowClear,
            minimumResultsForSearch: 0,
            language: {
                noResults: function () { return 'Tidak ada hasil'; },
                searching: function () { return 'Mencari...'; },
            },
        };

        if (ajaxUrl) {
            config.minimumInputLength = 0;
            config.ajax = {
                url: ajaxUrl,
                dataType: 'json',
                delay: 250,
                cache: true,
                data: function (params) {
                    return { q: params.term || '' };
                },
                processResults: function (data) {
                    var rows = data.results || data.data || data || [];

                    return {
                        results: rows.map(function (row) {
                            return {
                                id: row.id,
                                text: row.text || row.name || row.title || String(row.id),
                            };
                        }),
                    };
                },
            };
        }

        try {
            $el.select2(config);
            select.dataset.select2Ready = '1';
        } catch (error) {
            console.warn('Select2 init failed', error);
            return;
        }

        new MutationObserver(function () {
            syncDisabled(select, $el);
        }).observe(select, { attributes: true, attributeFilter: ['disabled'] });

        var reinitTimer = null;

        new MutationObserver(function () {
            clearTimeout(reinitTimer);
            reinitTimer = setTimeout(function () {
                if (document.activeElement === select) {
                    return;
                }

                var value = $el.val();

                try {
                    $el.select2('destroy');
                } catch (error) {
                    // ignore
                }

                select.dataset.select2Ready = '';
                initSelect(select);

                if (value !== null) {
                    $el.val(value).trigger('change.select2');
                }
            }, 250);
        }).observe(select, { childList: true });
    }

    function initAll(root) {
        (root || document).querySelectorAll('select').forEach(initSelect);
    }

    function boot() {
        ensureJQuery().then(ensureSelect2).then(function () {
            initAll(document);

            new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    mutation.addedNodes.forEach(function (node) {
                        if (node.nodeType !== 1) {
                            return;
                        }

                        if (node.matches && node.matches('select')) {
                            initSelect(node);
                        } else if (node.querySelectorAll) {
                            initAll(node);
                        }
                    });
                });
            }).observe(document.body, { childList: true, subtree: true });

            window.addEventListener('spa:navigated', function () {
                setTimeout(function () { initAll(document); }, 50);
            });
        }).catch(function (error) {
            console.warn('Select2 bootstrap failed', error);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
