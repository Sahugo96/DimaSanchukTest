/**
 * Doctors CPT JavaScript
 */

(function($) {
    'use strict';
    
    var DoctorsCPT = {
        
        /**
         * Инициализация всех функций
         */
        init: function() {
            this.initRatingStars();
            this.initFiltersForm();
            this.saveFilterState();
            this.initSmoothScroll();
            this.initAjaxFilters();
        },
        
        /**
         * Инициализация звезд рейтинга
         */
        initRatingStars: function() {
            $('.rating-stars').each(function() {
                var $this = $(this);
                var rating = parseFloat($this.data('rating'));
                
                if (isNaN(rating)) {
                    return;
                }
                
                var starsHtml = '';
                var fullStars = Math.floor(rating);
                var hasHalfStar = (rating - fullStars) >= 0.5;
                var emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);
                
                // Полные звезды
                for (var i = 0; i < fullStars; i++) {
                    starsHtml += '<span class="star full">★</span>';
                }
                
                // Половина звезды
                if (hasHalfStar) {
                    starsHtml += '<span class="star half">★</span>';
                }
                
                // Пустые звезды
                for (var j = 0; j < emptyStars; j++) {
                    starsHtml += '<span class="star empty">☆</span>';
                }
                
                $this.html(starsHtml);
            });
        },
        
        /**
         * Обработка формы фильтров
         */
        initFiltersForm: function() {
            var $filtersForm = $('.doctors-filters');
            
            if (!$filtersForm.length) {
                return;
            }
            
            // Сохраняем оригинальный action формы
            var originalAction = $filtersForm.attr('action');
            
            // При изменении фильтров
            $filtersForm.on('change', 'select', function() {
                // Можно добавить автоматическую отправку при изменении
                // $filtersForm.submit();
            });
            
            // При отправке формы
            $filtersForm.on('submit', function(e) {
                var $form = $(this);
                var hasValues = false;
                
                // Проверяем, есть ли выбранные значения в фильтрах
                $form.find('select[name="specialization"], select[name="city"], select[name="sort"]').each(function() {
                    if ($(this).val() !== '') {
                        hasValues = true;
                    }
                });
                
                // Если все фильтры пустые, предотвращаем стандартную отправку
                if (!hasValues) {
                    e.preventDefault();
                    
                    // Если есть скрытое поле post_type, сохраняем его
                    var postTypeField = $form.find('input[name="post_type"]');
                    var taxonomyField = $form.find('input[name*="taxonomy"]');
                    
                    // Формируем URL для редиректа
                    var redirectUrl = originalAction;
                    
                    // Добавляем post_type, если есть
                    if (postTypeField.length) {
                        redirectUrl = DoctorsCPT.addQueryParam(redirectUrl, 'post_type', postTypeField.val());
                    }
                    
                    // Добавляем таксономию, если есть
                    if (taxonomyField.length) {
                        var taxName = taxonomyField.attr('name');
                        var taxValue = taxonomyField.val();
                        redirectUrl = DoctorsCPT.addQueryParam(redirectUrl, taxName, taxValue);
                    }
                    
                    // Переходим по чистому URL
                    window.location.href = redirectUrl;
                }
            });
            
            // Обработка кнопки сброса
            $('.reset-button').on('click', function(e) {
                e.preventDefault();
                var resetUrl = $(this).attr('href');
                window.location.href = resetUrl;
            });
        },
        
        /**
         * Добавление параметра к URL
         */
        addQueryParam: function(url, key, value) {
            var separator = url.indexOf('?') === -1 ? '?' : '&';
            var param = encodeURIComponent(key) + '=' + encodeURIComponent(value);
            
            // Удаляем существующий параметр, если есть
            var urlParts = url.split('?');
            var baseUrl = urlParts[0];
            var queryString = urlParts[1] || '';
            
            if (queryString) {
                var params = queryString.split('&');
                var newParams = [];
                
                for (var i = 0; i < params.length; i++) {
                    var paramParts = params[i].split('=');
                    if (paramParts[0] !== encodeURIComponent(key)) {
                        newParams.push(params[i]);
                    }
                }
                
                newParams.push(param);
                return baseUrl + '?' + newParams.join('&');
            } else {
                return url + separator + param;
            }
        },
        
        /**
         * Сохранение состояния фильтров в localStorage
         */
        saveFilterState: function() {
            var $filtersForm = $('.doctors-filters');
            
            if (!$filtersForm.length) {
                return;
            }
            
            // Восстанавливаем сохраненные значения
            var savedFilters = localStorage.getItem('doctorsFilters');
            if (savedFilters) {
                try {
                    savedFilters = JSON.parse(savedFilters);
                    $.each(savedFilters, function(name, value) {
                        $filtersForm.find('[name="' + name + '"]').val(value);
                    });
                } catch(e) {
                    console.error('Error parsing saved filters:', e);
                }
            }
            
            // Сохраняем при изменении
            $filtersForm.on('change', 'select', function() {
                var filterState = {};
                $filtersForm.find('select').each(function() {
                    filterState[$(this).attr('name')] = $(this).val();
                });
                localStorage.setItem('doctorsFilters', JSON.stringify(filterState));
            });
        },
        
        /**
         * Плавная прокрутка к результатам
         */
        initSmoothScroll: function() {
            $('.doctors-filters').on('submit', function() {
                setTimeout(function() {
                    $('html, body').animate({
                        scrollTop: $('.doctors-grid').offset().top - 100
                    }, 500);
                }, 100);
            });
        },
        
        /**
         * AJAX фильтрация (опционально)
         */
        initAjaxFilters: function() {
            var $filtersForm = $('.doctors-filters');
            var $doctorsGrid = $('.doctors-grid');
            var $pagination = $('.pagination');
            var $noResults = $('.no-results');
            
            if (!$filtersForm.length || !$doctorsGrid.length) {
                return;
            }
            
            // Проверяем, есть ли поддержка AJAX
            if (typeof doctors_cpt === 'undefined' || !doctors_cpt.ajax_url) {
                return;
            }
            
            // Обработка AJAX фильтрации (если требуется)
            // Этот код можно раскомментировать для AJAX фильтрации
            
            /*
            $filtersForm.on('submit', function(e) {
                e.preventDefault();
                DoctorsCPT.loadDoctorsViaAjax();
            });
            
            $filtersForm.on('change', 'select', function() {
                if ($(this).hasClass('ajax-trigger')) {
                    DoctorsCPT.loadDoctorsViaAjax();
                }
            });
            */
        },
        
        /**
         * Загрузка врачей через AJAX
         */
        loadDoctorsViaAjax: function() {
            var $filtersForm = $('.doctors-filters');
            var $doctorsGrid = $('.doctors-grid');
            var $pagination = $('.pagination');
            var $noResults = $('.no-results');
            
            var formData = $filtersForm.serialize();
            
            $.ajax({
                url: doctors_cpt.ajax_url,
                type: 'POST',
                data: {
                    action: 'filter_doctors',
                    nonce: doctors_cpt.nonce,
                    form_data: formData
                },
                beforeSend: function() {
                    $doctorsGrid.addClass('loading');
                    $doctorsGrid.html('<div class="loading-spinner">Loading...</div>');
                },
                success: function(response) {
                    if (response.success) {
                        $doctorsGrid.html(response.data.content);
                        $pagination.html(response.data.pagination);
                        $noResults.html(response.data.no_results);
                        DoctorsCPT.initRatingStars();
                    }
                },
                error: function() {
                    // При ошибке перезагружаем страницу обычным способом
                    $filtersForm.off('submit').submit();
                },
                complete: function() {
                    $doctorsGrid.removeClass('loading');
                }
            });
        }
    };
    
    // Инициализация при загрузке документа
    $(document).ready(function() {
        DoctorsCPT.init();
    });
    
})(jQuery);