<script setup>
const videoId = 'tAI9MborDIY';

const videoUrl =
    `https://www.youtube.com/embed/${videoId}` +
    `?autoplay=1` +
    `&mute=1` +
    `&controls=0` +
    `&disablekb=1` +
    `&fs=0` +
    `&iv_load_policy=3` +
    `&loop=1` +
    `&playlist=${videoId}` +
    `&playsinline=1` +
    `&rel=0`;

const joinUrl = '/insiders-form';
</script>

<template>
    <section
        class="insiders-community"
        aria-labelledby="insiders-community-heading"
    >
        <!-- Video section -->
        <div class="insiders-community__visual">
            <!--
                Narrow central video shell creates the black sides
                visible in the original screenshot.
            -->
            <div class="insiders-community__video-shell">
                <iframe
                    class="insiders-community__video"
                    :src="videoUrl"
                    title="ChopnBlok Insider Community"
                    frameborder="0"
                    allow="autoplay; encrypted-media; picture-in-picture"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen
                ></iframe>
            </div>

            <div
                class="insiders-community__overlay"
                aria-hidden="true"
            ></div>

            <div class="insiders-community__visual-content">
                <h2
                    id="insiders-community-heading"
                    class="insiders-community__heading"
                >
                    <span>Join the ChòpnBlok</span>
                    <span>Insider Community</span>
                    <span>Today</span>
                </h2>
            </div>
        </div>

        <!-- CTA section -->
        <div class="insiders-community__cta">
            <div class="insiders-community__cta-inner">
                <h3 class="insiders-community__cta-title">
                    Join now to start earning points and accessing exclusive
                    perks.
                </h3>

                <p class="insiders-community__cta-description">
                    Sign up now and unlock a world of bold flavors, cultural
                    discovery, and exciting rewards. Don’t miss your chance to
                    be part of the ChòpnBlok journey.
                </p>

                <a
                    :href="joinUrl"
                    class="insiders-community__button"
                >
                    Join Now
                </a>
            </div>
        </div>
    </section>
</template>