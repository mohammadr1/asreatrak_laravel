function initHomeMedia(onFilter) {
    const section = document.querySelector('.home-media');
    const track = section?.querySelector('.home-media__track');
    if (!track?.children.length) return;

    const filters = section.querySelectorAll('[data-filter]');
    const [previous, next] = section.querySelectorAll('[data-step]');
    const empty = section.querySelector('.home-media__empty');
    const cards = Array.from(track.children);
    let visible = cards;
    let current = -1;

    function highlight(index) {
        if (index === current) return;
        visible[current]?.classList.remove('is-current');
        current = index;
        visible[current]?.classList.add('is-current');
        previous.disabled = current <= 0;
        next.disabled = current >= visible.length - 1;
    }

    function center(index, behavior = 'auto') {
        if (!visible[index]) return;
        const step = (track.scrollWidth - track.clientWidth) / Math.max(1, visible.length - 1);
        track.scrollTo({ left: -index * step, behavior });
        if (behavior === 'instant') highlight(index);
    }

    function reset(type) {
        visible[current]?.classList.remove('is-current');
        current = -1;
        visible = cards.filter(card => {
            card.hidden = type !== 'all' && card.dataset.type !== type;
            return !card.hidden;
        });
        empty.hidden = visible.length > 0;
        track.hidden = !visible.length;
        previous.disabled = next.disabled = true;
        center(visible.length >= 3 ? 1 : 0, 'instant');
    }

    track.addEventListener('scroll', () => {
        const range = track.scrollWidth - track.clientWidth;
        if (range <= 0) return;
        const progress = Math.min(1, Math.abs(track.scrollLeft) / range);
        highlight(Math.round(progress * (visible.length - 1)));
    }, { passive: true });

    for (const button of [previous, next]) {
        button.addEventListener('click', () => center(current + Number(button.dataset.step)));
    }

    track.addEventListener('keydown', event => {
        if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
        event.preventDefault();
        const index = current + (event.key === 'ArrowLeft' ? 1 : -1);
        visible[index]?.focus({ preventScroll: true });
        center(index);
    });

    filters.forEach(button => button.addEventListener('click', () => {
        const type = button.dataset.filter;
        filters.forEach(filter => filter.setAttribute('aria-pressed', filter === button));
        reset(type);
        onFilter(type);
    }));

    window.addEventListener('resize', () => center(current, 'instant'));
    reset('all');
}
