<script setup>
import { useParallaxSection } from '@/Composables/useParallaxSection';

const membershipUrl = 'https://example.com/join';

/*
 * Replace the temporary URL above with the real ChopnBlok
 * membership or loyalty-program registration link.
 */

const { sectionRef } = useParallaxSection({
    imageSpeed: 0.14,
    contentSpeed: 0.05,
    maxImageOffset: 75,
    maxContentOffset: 20,
});
</script>

<template>
    <section
        class="insiders-join"
        aria-labelledby="insiders-join-heading"
    >
        <!-- Static membership CTA -->
        <div class="insiders-join__cta">
            <div class="insiders-join__cta-container">
                <h2
                    id="insiders-join-heading"
                    class="insiders-join__heading"
                >
                    Are You Ready to Experience the Best of ChòpnBlok?
                </h2>

                <p class="insiders-join__description">
                    As a ChòpnBlok Insider, you’ll get first access to exclusive
                    updates, invites to special events, and more. Start earning
                    rewards for every meal and enjoy the perks of being part of
                    our tribe.
                    <span aria-hidden="true">🌍 ✨</span>
                </p>

                <p class="insiders-join__prompt">
                    <span aria-hidden="true">👉🏾</span>
                    Join now to start earning points and accessing exclusive
                    perks.
                </p>

                <a
                    :href="membershipUrl"
                    class="insiders-join__button"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Join Now
                </a>
            </div>
        </div>

        <!-- Parallax food image -->
        <div
            ref="sectionRef"
            class="insiders-join__visual"
            aria-label="ChopnBlok food selections"
        >
            <div
                class="insiders-join__background"
                aria-hidden="true"
            ></div>

            <div
                class="insiders-join__overlay"
                aria-hidden="true"
            ></div>

            <div class="insiders-join__visual-content"></div>
        </div>
    </section>
</template>