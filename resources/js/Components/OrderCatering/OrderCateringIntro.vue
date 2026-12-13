<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <section
        class="order-catering-intro"
        aria-labelledby="order-catering-intro-heading"
    >
        <div class="order-catering-intro__container">
            <div class="order-catering-intro__media">
                <img
                    src="/images/order-catering/order-catering-intro.webp"
                    alt="A selection of ChopnBlok West African dishes served on a table"
                    class="order-catering-intro__image"
                    loading="eager"
                    decoding="async"
                />
            </div>

            <div class="order-catering-intro__content">
                <h1
                    id="order-catering-intro-heading"
                    class="order-catering-intro__heading"
                >
                    <span>Order Online or</span>
                    <span>Cater With Us!</span>
                </h1>

                <div class="order-catering-intro__copy">
                    <p>
                        Order your favorite ChopnBlok dish ahead and pick it up
                        at The Post or Montrose!
                    </p>

                    <p>
                        Planning an event? We also offer catering —
                        <p style="font-weight: bolder;">
                            submit your inquiry today!
                    </p>
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>