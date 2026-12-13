import { onBeforeUnmount, onMounted, ref } from 'vue';

/**
 * Adds a smooth parallax effect to a section.
 *
 * The background moves slightly downward while
 * the content moves slightly upward during scrolling.
 */
export const useParallaxSection = ({
    imageSpeed = 0.12,
    contentSpeed = -0.18,
    maxImageShift = 90,
    maxContentShift = 120,
    imageVariable = '--parallax-image-y',
    contentVariable = '--parallax-content-y',
} = {}) => {
    const sectionRef = ref(null);

    let animationFrameId = null;

    const clamp = (value, minimum, maximum) => {
        return Math.min(Math.max(value, minimum), maximum);
    };

    const updateParallax = () => {
        const section = sectionRef.value;

        if (!section) {
            return;
        }

        const sectionRect = section.getBoundingClientRect();
        const viewportHeight = window.innerHeight;

        /*
         * Skip calculations when the section is far
         * outside the visible viewport.
         */
        if (
            sectionRect.bottom < -200 ||
            sectionRect.top > viewportHeight + 200
        ) {
            return;
        }

        const viewportCenter = viewportHeight / 2;
        const sectionCenter =
            sectionRect.top + sectionRect.height / 2;

        /*
         * This value increases as the user scrolls down
         * through the section.
         */
        const distanceFromCenter =
            viewportCenter - sectionCenter;

        const imageMovement = clamp(
            distanceFromCenter * imageSpeed,
            -maxImageShift,
            maxImageShift,
        );

        const contentMovement = clamp(
            distanceFromCenter * contentSpeed,
            -maxContentShift,
            maxContentShift,
        );

        section.style.setProperty(
            imageVariable,
            `${imageMovement}px`,
        );

        section.style.setProperty(
            contentVariable,
            `${contentMovement}px`,
        );
    };

    const scheduleParallaxUpdate = () => {
        if (animationFrameId !== null) {
            return;
        }

        animationFrameId = window.requestAnimationFrame(() => {
            updateParallax();
            animationFrameId = null;
        });
    };

    onMounted(() => {
        updateParallax();

        window.addEventListener(
            'scroll',
            scheduleParallaxUpdate,
            { passive: true },
        );

        window.addEventListener(
            'resize',
            scheduleParallaxUpdate,
        );
    });

    onBeforeUnmount(() => {
        window.removeEventListener(
            'scroll',
            scheduleParallaxUpdate,
        );

        window.removeEventListener(
            'resize',
            scheduleParallaxUpdate,
        );

        if (animationFrameId !== null) {
            window.cancelAnimationFrame(animationFrameId);
        }
    });

    return {
        sectionRef,
    };
};