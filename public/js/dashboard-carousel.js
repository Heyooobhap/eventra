(() => {
    const prefersReducedMotion = window.matchMedia
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('.carousel-shell').forEach((carousel) => {
        const radios = Array.from(carousel.querySelectorAll('.carousel-choice'));
        const track = carousel.querySelector('.carousel-track');
        const eventTrack = carousel.querySelector('.featured-event-track');
        const controlStates = Array.from(carousel.querySelectorAll('.carousel-control-state'));
        const eventInfos = Array.from(carousel.querySelectorAll('.featured-event-info'));

        if (radios.length < 2 || !track || !eventTrack) {
            return;
        }

        let activeIndex = radios.findIndex((radio) => radio.checked);
        let autoplayTimer;
        let pendingWrapReset;

        if (activeIndex < 0) {
            activeIndex = 0;
        }

        const syncActiveInfo = (position) => {
            eventInfos.forEach((info, infoIndex) => {
                info.setAttribute('aria-hidden', String(infoIndex !== position));
            });
        };

        const syncActiveSlide = (index, infoPosition) => {
            activeIndex = index;
            radios.forEach((radio, radioIndex) => {
                radio.checked = radioIndex === activeIndex;
            });
            controlStates.forEach((state, stateIndex) => {
                state.classList.toggle('is-active', stateIndex === activeIndex);
            });
            syncActiveInfo(infoPosition);
        };

        const clearPendingWrapReset = () => {
            if (!pendingWrapReset) {
                return;
            }

            window.clearTimeout(pendingWrapReset.timer);
            track.removeEventListener('transitionend', pendingWrapReset.handler);
            pendingWrapReset = null;
        };

        const moveToSlide = (requestedIndex) => {
            const slideCount = radios.length;
            const nextIndex = (requestedIndex + slideCount) % slideCount;

            if (nextIndex === activeIndex) {
                return;
            }

            clearPendingWrapReset();

            const previousIndex = activeIndex;
            const forwardDistance = (nextIndex - previousIndex + slideCount) % slideCount;
            const movingForward = forwardDistance === 1;
            const movingBackward = forwardDistance === slideCount - 1;
            const wrapsBackward = movingBackward && previousIndex === 0 && nextIndex === slideCount - 1;
            const wrapsForward = movingForward && previousIndex === slideCount - 1 && nextIndex === 0;
            const trackPosition = wrapsBackward
                ? 0
                : wrapsForward
                    ? slideCount + 1
                    : nextIndex + 1;

            syncActiveSlide(nextIndex, trackPosition);
            track.style.transform = `translateX(-${trackPosition * 100}%)`;
            eventTrack.style.transform = `translateX(-${trackPosition * 100}%)`;

            if (!wrapsBackward && !wrapsForward) {
                return;
            }

            const normalPosition = (nextIndex + 1) * 100;
            const handler = (event) => {
                if (event && (event.target !== track || event.propertyName !== 'transform')) {
                    return;
                }

                if (!pendingWrapReset || pendingWrapReset.handler !== handler) {
                    return;
                }

                clearPendingWrapReset();
                track.classList.add('is-resetting');
                eventTrack.classList.add('is-resetting');
                track.style.transform = `translateX(-${normalPosition}%)`;
                eventTrack.style.transform = `translateX(-${normalPosition}%)`;
                syncActiveInfo(normalPosition / 100);
                window.requestAnimationFrame(() => {
                    track.classList.remove('is-resetting');
                    eventTrack.classList.remove('is-resetting');
                });
            };

            pendingWrapReset = {
                handler,
                timer: window.setTimeout(handler, 850),
            };
            track.addEventListener('transitionend', handler);
        };

        const scheduleAutoplay = () => {
            window.clearTimeout(autoplayTimer);

            if (prefersReducedMotion) {
                return;
            }

            autoplayTimer = window.setTimeout(() => {
                moveToSlide(activeIndex + 1);
                scheduleAutoplay();
            }, 3000);
        };

        syncActiveSlide(activeIndex, activeIndex + 1);
        track.style.transform = `translateX(-${(activeIndex + 1) * 100}%)`;
        eventTrack.style.transform = `translateX(-${(activeIndex + 1) * 100}%)`;

        radios.forEach((radio, index) => {
            radio.addEventListener('change', () => {
                if (radio.checked) {
                    moveToSlide(index);
                    scheduleAutoplay();
                }
            });
        });

        scheduleAutoplay();
    });
})();