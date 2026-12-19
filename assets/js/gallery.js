/**
 * Glydora - Frontend Core
 * 100% Native Implementation: Seamless Infinite Loop, Responsive Grid & Lightbox
 */
(function ($) {
    'use strict';

    const l10n = window.glydoraFrontendL10n || {};

    /* =========================================================================
     * 1. NATIVE LIGHTBOX MODULE (Zero Dependencies)
     * ========================================================================= */
    const GlydoraLightbox = {
        overlay: null,
        content: null,
        counter: null,
        currentItems: [],
        currentIndex: 0,
        touchStartX: 0,

        init: function () {
            this.buildDOM();
            this.bindEvents();
        },

        buildDOM: function () {
            if ($('#glydora-lightbox-overlay').length) {
                this.overlay = $('#glydora-lightbox-overlay');
                this.content = this.overlay.find('.glydora-lb-content');
                this.counter = this.overlay.find('.glydora-lb-counter');
                return;
            }

            const $overlay = $('<div />', {
                id: 'glydora-lightbox-overlay',
                class: 'glydora-lb-overlay',
                role: 'dialog',
                'aria-modal': 'true',
                'aria-label': l10n.mediaPreview || 'Media Preview'
            });

            const $topbar = $('<div />', { class: 'glydora-lb-topbar' });
            const $counter = $('<div />', { class: 'glydora-lb-counter' });
            const $closeBtn = $('<button />', {
                type: 'button',
                class: 'glydora-lb-close',
                'aria-label': l10n.closeLabel || 'Close (Esc)',
                html: '&times;'
            });
            $topbar.append($counter).append($closeBtn);

            const $stage = $('<div />', { class: 'glydora-lb-stage' });
            const $prevBtn = $('<button />', {
                type: 'button',
                class: 'glydora-lb-nav glydora-lb-prev',
                'aria-label': l10n.prevLabel || 'Previous',
                html: '&#10094;'
            });
            const $content = $('<div />', { class: 'glydora-lb-content' });
            const $nextBtn = $('<button />', {
                type: 'button',
                class: 'glydora-lb-nav glydora-lb-next',
                'aria-label': l10n.nextLabel || 'Next',
                html: '&#10095;'
            });
            $stage.append($prevBtn).append($content).append($nextBtn);

            $overlay.append($topbar).append($stage);
            this.overlay = $overlay.appendTo('body');
            this.content = $content;
            this.counter = $counter;
        },

        bindEvents: function () {
            const self = this;

            // Trigger click on gallery items
            $(document).on('click.glydoraLightbox', '.glydora-item, .glydora-lightbox-trigger', function (e) {
                e.preventDefault();
                const $link = $(this).closest('a');
                if (!$link.length) return;

                const galleryId = $link.data('gallery') || 'default-gallery';

                // Exclude clones from gallery collection to keep true count & order
                const $galleryLinks = $('a[data-gallery="' + galleryId + '"]').filter(function () {
                    return !$(this).closest('.glydora-clone').length;
                });

                self.currentItems = [];
                const clickedUrl = $link.attr('href');
                let foundIndex = 0;

                $galleryLinks.each(function (idx) {
                    const $item = $(this);
                    const url = $item.attr('href');
                    self.currentItems.push({
                        url: url,
                        type: $item.data('type') === 'video' ? 'video' : 'image',
                        title: $item.attr('title') || $item.find('img').attr('alt') || ''
                    });
                    if ($item.is($link) || url === clickedUrl) {
                        foundIndex = idx;
                    }
                });

                self.open(foundIndex);
            });

            // Close actions
            this.overlay.on('click.glydoraLightbox', '.glydora-lb-close', function () {
                self.close();
            });

            this.overlay.on('click.glydoraLightbox', function (e) {
                if ($(e.target).hasClass('glydora-lb-stage') || $(e.target).hasClass('glydora-lb-overlay')) {
                    self.close();
                }
            });

            // Prev / Next Buttons
            this.overlay.on('click.glydoraLightbox', '.glydora-lb-prev', function (e) {
                e.stopPropagation();
                self.prev();
            });

            this.overlay.on('click.glydoraLightbox', '.glydora-lb-next', function (e) {
                e.stopPropagation();
                self.next();
            });

            // Keyboard navigation
            $(document).on('keydown.glydoraLightbox', function (e) {
                if (!self.overlay.hasClass('glydora-lb-active')) return;

                if (e.key === 'Escape' || e.keyCode === 27) {
                    self.close();
                } else if (e.key === 'ArrowLeft' || e.keyCode === 37) {
                    self.prev();
                } else if (e.key === 'ArrowRight' || e.keyCode === 39) {
                    self.next();
                }
            });

            // Mobile Swipe Support
            this.overlay.on('touchstart.glydoraLightbox', function (e) {
                self.touchStartX = e.originalEvent.touches[0].clientX;
            });

            this.overlay.on('touchend.glydoraLightbox', function (e) {
                const touchEndX = e.originalEvent.changedTouches[0].clientX;
                const diff = touchEndX - self.touchStartX;
                if (Math.abs(diff) > 45) {
                    if (diff > 0) {
                        self.prev();
                    } else {
                        self.next();
                    }
                }
            });
        },

        open: function (index) {
            this.currentIndex = index;
            this.overlay.addClass('glydora-lb-active');
            $('body').addClass('glydora-lb-open');
            this.renderMedia();
        },

        close: function () {
            this.overlay.removeClass('glydora-lb-active');
            $('body').removeClass('glydora-lb-open');
            this.content.empty();
        },

        prev: function () {
            if (this.currentItems.length <= 1) return;
            this.currentIndex = (this.currentIndex - 1 + this.currentItems.length) % this.currentItems.length;
            this.renderMedia();
        },

        next: function () {
            if (this.currentItems.length <= 1) return;
            this.currentIndex = (this.currentIndex + 1) % this.currentItems.length;
            this.renderMedia();
        },

        renderMedia: function () {
            const item = this.currentItems[this.currentIndex];
            if (!item) return;

            this.content.empty();
            let mediaEl;

            if (item.type === 'video') {
                mediaEl = $('<video />', {
                    class: 'glydora-lb-media glydora-lb-video',
                    controls: true,
                    autoplay: true,
                    playsinline: true
                });
                mediaEl.append($('<source />', { src: item.url }));
                mediaEl.append(document.createTextNode(l10n.videoUnsupported || 'Your browser does not support HTML5 video.'));
            } else {
                mediaEl = $('<img />', {
                    class: 'glydora-lb-media glydora-lb-img',
                    alt: item.title || '',
                    src: item.url
                });
            }

            this.content.append(mediaEl);

            if (this.currentItems.length > 1) {
                this.counter.text((this.currentIndex + 1) + ' / ' + this.currentItems.length);
                this.overlay.find('.glydora-lb-nav').show();
            } else {
                this.counter.text('');
                this.overlay.find('.glydora-lb-nav').hide();
            }
        }
    };


    /* =========================================================================
     * 1B. JUSTIFIED MOSAIC MASONRY HELPER (Uniform Flush Rows, Natural Ratios)
     * ========================================================================= */
    function layoutJustifiedMasonry($container, desktopCols, gap) {
        const containerWidth = $container.width();
        if (!containerWidth || containerWidth <= 0) return;

        let items = $container.data('glydora-items');
        if (!items) {
            items = $container.children('.glydora-item').detach().toArray();
            $container.data('glydora-items', items);
        } else {
            $container.find('.glydora-item').detach();
        }

        if (!items.length) return;

        const winWidth = $(window).width();
        let colCount = desktopCols || 4;
        if (winWidth <= 480) {
            colCount = 1;
        } else if (winWidth <= 768) {
            colCount = Math.min(colCount, 2);
        } else if (winWidth <= 1200) {
            colCount = Math.min(colCount, 3);
        }
        colCount = Math.max(1, colCount);

        const itemData = items.map(function (el) {
            let ratio = parseFloat($(el).attr('data-ratio'));
            if (!ratio || ratio <= 0) {
                const img = $(el).find('img')[0];
                ratio = (img && img.naturalWidth && img.naturalHeight)
                    ? (img.naturalWidth / img.naturalHeight)
                    : 1.3333;
            }
            return { el: el, ratio: ratio };
        });

        // Partition items into balanced rows (~colCount items per row)
        const numRows = Math.min(itemData.length, Math.max(1, Math.round(itemData.length / colCount)));
        const totalRatio = itemData.reduce(function (sum, it) { return sum + it.ratio; }, 0);
        const targetRatioPerRow = totalRatio / numRows;

        const rows = [];
        let idx = 0;
        for (let r = 0; r < numRows; r++) {
            const remainingRows = numRows - r;
            const remainingItems = itemData.length - idx;

            if (remainingRows === 1) {
                rows.push(itemData.slice(idx));
                break;
            }

            const row = [];
            let rowRatio = 0;
            while (idx < itemData.length) {
                const leftAfter = itemData.length - idx - 1;
                if (leftAfter < remainingRows - 1) break;

                const nextRatio = itemData[idx].ratio;
                if (row.length > 0 && Math.abs((rowRatio + nextRatio) - targetRatioPerRow) > Math.abs(rowRatio - targetRatioPerRow)) {
                    break;
                }

                row.push(itemData[idx]);
                rowRatio += nextRatio;
                idx++;

                if (row.length >= colCount + 1) break;
            }

            if (!row.length && idx < itemData.length) {
                row.push(itemData[idx]);
                idx++;
            }
            rows.push(row);
        }

        $container.empty().addClass('glydora-justified-ready');

        rows.forEach(function (row) {
            const sumRatio = row.reduce(function (sum, it) { return sum + it.ratio; }, 0);
            const totalGaps = Math.max(0, row.length - 1) * gap;
            const availableWidth = Math.max(100, containerWidth - totalGaps);
            const rowHeight = Math.round(availableWidth / sumRatio);

            const $row = $('<div />', { class: 'glydora-masonry-row' }).css('height', rowHeight + 'px');
            row.forEach(function (it) {
                $(it.el).css('flex', it.ratio + ' 1 0%');
                $row.append(it.el);
            });
            $container.append($row);
        });
    }

    /* =========================================================================
     * 2. NATIVE SLIDER MODULE WITH SEAMLESS INFINITE LOOP
     * ========================================================================= */
    function GlydoraSlider(container) {
        this.container = $(container);
        this.track = this.container.find('.glydora-slider-track');
        this.originalSlides = this.track.children(':not(.glydora-clone)');
        this.realSlidesCount = this.originalSlides.length;

        let config = {};
        try {
            config = JSON.parse(this.container.attr('data-glydora-config') || '{}');
        } catch (e) {
            config = {};
        }

        this.isGridSlider  = !!config.is_grid_slider;
        this.desktopCols   = parseInt(config.columns, 10) || 4;
        this.rows          = parseInt(config.rows, 10) || 1;
        this.gap           = typeof config.gap !== 'undefined' ? parseInt(config.gap, 10) : 16;
        this.autoplay      = !!config.autoplay;
        this.speed         = Math.max(1000, parseInt(config.speed, 10) || 4000);
        this.arrows        = config.arrows !== false;
        this.dots          = config.dots !== false;
        this.loopRequested = !!config.loop;

        this.currentIndex    = 0;
        this.visibleCols     = 1;
        this.slideWidth      = 0;
        this.cloneCount      = 0;
        this.canLoop         = false;
        this.maxIndex        = 0;
        this.isTransitioning = false;
        this.timer           = null;
        this.allSlides       = this.originalSlides;

        this.init();
    }

    GlydoraSlider.prototype.init = function () {
        if (!this.realSlidesCount) return;

        this.container.addClass('glydora-native-slider-ready');
        this.track.addClass('glydora-native-track');

        this.setupLayoutAndClones();
        this.buildControls();
        this.bindEvents();
        this.updateSlidePosition(false);

        if (this.autoplay) {
            this.startAutoplay();
        }
    };

    GlydoraSlider.prototype.buildMasonryColumns = function () {
        const self = this;
        const containerWidth = this.container.width();

        this.originalSlides.find('.glydora-slide-masonry').each(function () {
            const $masonry = $(this);
            $masonry.css('width', containerWidth ? containerWidth + 'px' : '100%');
            layoutJustifiedMasonry($masonry, self.desktopCols, self.gap);
            $masonry.css('width', '100%');
        });
    };

    GlydoraSlider.prototype.setupLayoutAndClones = function () {
        // 0. Build responsive masonry column buckets before cloning
        if (this.isGridSlider) {
            this.buildMasonryColumns();
        }

        // 1. Calculate responsive columns
        const containerWidth = this.container.width();
        const winWidth = $(window).width();

        if (this.isGridSlider) {
            this.visibleCols = 1;
        } else {
            if (winWidth < 576) {
                this.visibleCols = 1;
            } else if (winWidth < 768) {
                this.visibleCols = Math.min(this.desktopCols, 2);
            } else if (winWidth < 1024) {
                this.visibleCols = Math.min(this.desktopCols, 3);
            } else {
                this.visibleCols = this.desktopCols;
            }
        }

        // 2. Determine if infinite loop is active
        if (this.isGridSlider) {
            this.canLoop = this.loopRequested && (this.realSlidesCount > 1);
            this.cloneCount = this.canLoop ? 1 : 0;
        } else {
            this.canLoop = this.loopRequested && (this.realSlidesCount > this.visibleCols);
            this.cloneCount = this.canLoop ? Math.min(this.realSlidesCount, Math.max(this.visibleCols, 2)) : 0;
        }

        // 3. Clear existing clones and insert fresh ones if looping
        this.track.find('.glydora-clone').remove();

        if (this.canLoop && this.cloneCount > 0) {
            // Append clones to the end (from the start of originals)
            for (let i = 0; i < this.cloneCount; i++) {
                const cloneIdx = i % this.realSlidesCount;
                const $endClone = this.originalSlides.eq(cloneIdx).clone(true).addClass('glydora-clone');
                this.track.append($endClone);
            }

            // Prepend clones to the beginning (from the end of originals)
            for (let i = 0; i < this.cloneCount; i++) {
                const cloneIdx = (this.realSlidesCount - 1 - (i % this.realSlidesCount));
                const $startClone = this.originalSlides.eq(cloneIdx).clone(true).addClass('glydora-clone');
                this.track.prepend($startClone);
            }
        }

        this.allSlides = this.track.children();

        // 4. Calculate slide width and spacing
        if (this.isGridSlider) {
            this.slideWidth = containerWidth;
            this.maxIndex = Math.max(0, this.realSlidesCount - 1);
            this.allSlides.css({
                'flex': '0 0 100%',
                'width': containerWidth + 'px',
                'margin-right': '0px'
            });
        } else {
            const totalGaps = (this.visibleCols - 1) * this.gap;
            this.slideWidth = Math.floor((containerWidth - totalGaps) / this.visibleCols);
            this.maxIndex = Math.max(0, this.realSlidesCount - this.visibleCols);

            const self = this;
            const totalSlides = this.allSlides.length;
            this.allSlides.each(function (i) {
                $(this).css({
                    'flex': '0 0 ' + self.slideWidth + 'px',
                    'width': self.slideWidth + 'px',
                    'margin-right': (i === totalSlides - 1 ? 0 : self.gap) + 'px'
                });
            });
        }

        if (!this.canLoop && this.currentIndex > this.maxIndex) {
            this.currentIndex = this.maxIndex;
        }
    };

    GlydoraSlider.prototype.getOffset = function (index) {
        const effectiveIndex = index + this.cloneCount;
        if (this.isGridSlider) {
            return effectiveIndex * this.slideWidth;
        }
        return effectiveIndex * (this.slideWidth + this.gap);
    };

    GlydoraSlider.prototype.buildControls = function () {
        const self = this;

        // Navigation arrows
        if (this.arrows) {
            let prevBtn = this.container.find('.glydora-arrow-prev');
            let nextBtn = this.container.find('.glydora-arrow-next');

            if (!prevBtn.length) {
                prevBtn = $('<button />', {
                    type: 'button',
                    class: 'glydora-native-nav glydora-arrow-prev',
                    'aria-label': l10n.prevSlideLabel || 'Previous slide'
                }).appendTo(this.container);
            }
            if (!nextBtn.length) {
                nextBtn = $('<button />', {
                    type: 'button',
                    class: 'glydora-native-nav glydora-arrow-next',
                    'aria-label': l10n.nextSlideLabel || 'Next slide'
                }).appendTo(this.container);
            }

            prevBtn.off('click.glydora').on('click.glydora', function (e) {
                e.preventDefault();
                self.prev();
            });

            nextBtn.off('click.glydora').on('click.glydora', function (e) {
                e.preventDefault();
                self.next();
            });
        }

        // Pagination dots
        if (this.dots) {
            let dotsWrap = this.container.find('.glydora-dots');
            if (!dotsWrap.length) {
                dotsWrap = $('<div />', { class: 'glydora-native-dots glydora-dots' }).appendTo(this.container);
            }
            this.dotsWrap = dotsWrap;
            this.updateDots();
        }
    };

    GlydoraSlider.prototype.updateDots = function () {
        if (!this.dots || !this.dotsWrap) return;
        this.dotsWrap.empty();

        const count = this.canLoop ? this.realSlidesCount : (this.maxIndex + 1);
        if (count <= 1) return;

        const self = this;
        const prefix = l10n.goToSlidePrefix || 'Go to slide ';
        for (let i = 0; i < count; i++) {
            const dot = $('<button />', {
                type: 'button',
                class: 'glydora-native-dot',
                'aria-label': prefix + (i + 1)
            });
            dot.on('click', (function (index) {
                return function (e) {
                    e.preventDefault();
                    self.goTo(index);
                };
            })(i));
            this.dotsWrap.append(dot);
        }
        this.updateActiveDot();
    };

    GlydoraSlider.prototype.updateActiveDot = function () {
        if (!this.dots || !this.dotsWrap) return;
        const normalizedIndex = (this.currentIndex % this.realSlidesCount + this.realSlidesCount) % this.realSlidesCount;
        this.dotsWrap.find('.glydora-native-dot').removeClass('active').eq(normalizedIndex).addClass('active');
    };

    GlydoraSlider.prototype.updateSlidePosition = function (animate) {
        if (typeof animate === 'undefined') animate = true;

        const offset = this.getOffset(this.currentIndex);

        if (animate) {
            this.isTransitioning = true;
            this.track.css({
                'transition': 'transform 0.45s cubic-bezier(0.25, 1, 0.5, 1), height 0.3s ease',
                'transform': 'translate3d(-' + offset + 'px, 0, 0)'
            });
        } else {
            this.track.css({
                'transition': 'none',
                'transform': 'translate3d(-' + offset + 'px, 0, 0)'
            });
            // Force browser layout repaint
            if (this.track[0]) this.track[0].offsetHeight;
        }

        if (this.isGridSlider && this.allSlides.length) {
            const effectiveIndex = Math.max(0, Math.min(this.allSlides.length - 1, this.currentIndex + this.cloneCount));
            const activeHeight = this.allSlides.eq(effectiveIndex).outerHeight();
            if (activeHeight > 0) {
                this.track.css('height', activeHeight + 'px');
            }
        }

        this.updateActiveDot();

        // Disable arrows at boundary when loop is false
        if (!this.canLoop) {
            const prevBtn = this.container.find('.glydora-arrow-prev');
            const nextBtn = this.container.find('.glydora-arrow-next');
            prevBtn.toggleClass('glydora-nav-disabled', this.currentIndex <= 0);
            nextBtn.toggleClass('glydora-nav-disabled', this.currentIndex >= this.maxIndex);
        }
    };

    GlydoraSlider.prototype.next = function () {
        if (this.isTransitioning) return;

        if (this.canLoop) {
            this.currentIndex++;
            this.updateSlidePosition(true);
        } else {
            if (this.currentIndex < this.maxIndex) {
                this.currentIndex++;
                this.updateSlidePosition(true);
            }
        }
    };

    GlydoraSlider.prototype.prev = function () {
        if (this.isTransitioning) return;

        if (this.canLoop) {
            this.currentIndex--;
            this.updateSlidePosition(true);
        } else {
            if (this.currentIndex > 0) {
                this.currentIndex--;
                this.updateSlidePosition(true);
            }
        }
    };

    GlydoraSlider.prototype.goTo = function (index) {
        if (this.isTransitioning) return;
        this.currentIndex = index;
        this.updateSlidePosition(true);
    };

    GlydoraSlider.prototype.startAutoplay = function () {
        const self = this;
        this.stopAutoplay();
        this.timer = setInterval(function () {
            self.next();
        }, this.speed);
    };

    GlydoraSlider.prototype.stopAutoplay = function () {
        if (this.timer) {
            clearInterval(this.timer);
            this.timer = null;
        }
    };

    GlydoraSlider.prototype.bindEvents = function () {
        const self = this;

        // Seamless Infinite Loop Reset on transitionend
        this.track.on('transitionend webkitTransitionEnd', function (e) {
            if (e.target !== self.track[0]) return;
            self.isTransitioning = false;

            if (self.canLoop) {
                if (self.currentIndex >= self.realSlidesCount) {
                    // Forward wrap: reset to start without animation
                    self.currentIndex = self.currentIndex - self.realSlidesCount;
                    self.updateSlidePosition(false);
                } else if (self.currentIndex < 0) {
                    // Backward wrap: reset to end without animation
                    self.currentIndex = self.realSlidesCount + self.currentIndex;
                    self.updateSlidePosition(false);
                }
            }
        });

        // Recalculate grid-slider height as lazy images finish loading (capture phase since load does not bubble)
        if (this.isGridSlider && this.container[0]) {
            this.container[0].addEventListener('load', function (e) {
                if (e.target && e.target.tagName === 'IMG') {
                    const effectiveIndex = Math.max(0, Math.min(self.allSlides.length - 1, self.currentIndex + self.cloneCount));
                    const activeHeight = self.allSlides.eq(effectiveIndex).outerHeight();
                    if (activeHeight > 0) {
                        self.track.css('height', activeHeight + 'px');
                    }
                }
            }, true);
        }

        // Resize handler with debounce
        let resizeTimer = null;
        $(window).on('resize.glydora', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                self.setupLayoutAndClones();
                self.updateDots();
                self.updateSlidePosition(false);
            }, 100);
        });

        // Autoplay hover pause
        if (this.autoplay) {
            this.container.on('mouseenter.glydora', function () {
                self.stopAutoplay();
            }).on('mouseleave.glydora', function () {
                self.startAutoplay();
            });
        }

        // Touch & Mouse Drag Gestures
        let startX = 0;
        let isDown = false;
        let diffX = 0;

        this.track.on('touchstart.glydora mousedown.glydora', function (e) {
            if (self.isTransitioning) return;
            isDown = true;
            startX = e.type === 'touchstart' ? e.originalEvent.touches[0].clientX : e.clientX;
            diffX = 0;
        });

        $(window).on('touchmove.glydora mousemove.glydora', function (e) {
            if (!isDown) return;
            const currentX = e.type === 'touchmove' ? e.originalEvent.touches[0].clientX : e.clientX;
            diffX = currentX - startX;
        });

        $(window).on('touchend.glydora mouseup.glydora', function () {
            if (!isDown) return;
            isDown = false;
            if (Math.abs(diffX) > 40) {
                if (diffX < 0) {
                    self.next();
                } else {
                    self.prev();
                }
            }
            diffX = 0;
        });
    };

    /* =========================================================================
     * 3. INITIALIZATION ON DOM READY
     * ========================================================================= */
    $(document).ready(function () {
        // Init Lightbox
        GlydoraLightbox.init();

        // Init standalone Justified Masonry Grids
        function initStandaloneMasonry() {
            $('.glydora-horizontal-gallery').each(function () {
                const $el = $(this);
                const cols = parseInt($el.attr('data-glydora-cols'), 10) || 4;
                const gap = parseInt($el.attr('data-glydora-gap'), 10);
                layoutJustifiedMasonry($el, cols, isNaN(gap) ? 16 : gap);
            });
        }

        initStandaloneMasonry();
        let standaloneResizeTimer = null;
        $(window).on('resize.glydoraMasonry', function () {
            clearTimeout(standaloneResizeTimer);
            standaloneResizeTimer = setTimeout(initStandaloneMasonry, 100);
        });

        // Init all sliders
        $('.glydora-slider-container').each(function () {
            new GlydoraSlider(this);
        });
    });

})(jQuery);
