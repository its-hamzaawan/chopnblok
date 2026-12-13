<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const policySections = [
    {
        title: 'Purpose of Data Collection',
        content: [
            {
                type: 'paragraph',
                text: 'We collect your information exclusively for operational purposes, such as:',
            },
            {
                type: 'list',
                items: [
                    'Confirming reservations or orders',
                    'Providing service-related updates',
                    'Answering direct inquiries',
                ],
            },
            {
                type: 'strong',
                text: 'We do not use SMS to send marketing or promotional offers.',
            },
        ],
    },
    {
        title: 'Information We Collect',
        content: [
            {
                type: 'paragraph',
                text: 'When you opt in to receive SMS messages from ChòpnBlọk Montrose, we may collect the following:',
            },
            {
                type: 'list',
                items: [
                    'Your mobile phone number',
                    'Your name, if provided',
                    'Information related to your reservation or service request',
                ],
            },
        ],
    },
    {
        title: 'Data Sharing Statement',
        content: [
            {
                type: 'paragraph',
                text: 'By opting in to receive SMS communications from ChòpnBlọk Montrose, you agree to the terms outlined below. These messages are intended to provide operational and service-related information only.',
            },
            {
                type: 'strong',
                text: 'We do not share, sell, rent, or distribute your mobile information with third parties for marketing or promotional purposes.',
            },
        ],
    },
    {
        title: 'Types of Messages',
        content: [
            {
                type: 'paragraph',
                text: 'ChòpnBlọk Montrose may send SMS messages related to:',
            },
            {
                type: 'list',
                items: [
                    'Order confirmations and pickup updates',
                    'Reservation scheduling or modifications',
                    'Questions or clarifications related to your visit',
                    'General service-related updates',
                    'One-to-one conversations initiated by a ChòpnBlọk Montrose team member',
                ],
            },
            {
                type: 'strong',
                text: 'Please note: No promotional or marketing messages will be sent via SMS.',
            },
        ],
    },
    {
        title: 'Message Frequency',
        content: [
            {
                type: 'paragraph',
                text: 'Message frequency may vary depending on your reservation, order, or service request.',
            },
        ],
    },
    {
        title: 'Opt-Out Instructions',
        content: [
            {
                type: 'html',
                text: 'You may opt out of SMS communications at any time by replying <strong>“STOP”</strong> to any message. You will receive confirmation of your opt-out and will no longer receive text messages from us.',
            },
        ],
    },
    {
        title: 'Help Instructions',
        content: [
            {
                type: 'html',
                text: 'If you need assistance or have questions regarding our SMS service, reply <strong>“HELP”</strong> at any time. A team member will respond during business hours.',
            },
        ],
    },
    {
        title: 'Message and Data Rates',
        content: [
            {
                type: 'paragraph',
                text: 'Message and data rates may apply depending on your mobile carrier plan. ChòpnBlọk Montrose is not responsible for any charges incurred from your service provider.',
            },
        ],
    },
    {
        title: 'Privacy and Data Use',
        content: [
            {
                type: 'paragraph',
                text: 'We are committed to protecting your information. Your phone number and related data will only be used for operational purposes and will not be shared with third parties for marketing.',
            },
        ],
    },
];
</script>

<template>
    <PublicLayout active-page="privacy-policy">
        <Head title="Privacy Policy" />

        <main class="privacy-policy-page">
            <section class="privacy-policy">
                <div class="privacy-policy__container">
                    <header class="privacy-policy__header">
                        <p class="privacy-policy__brand">
                            ChòpnBlọk Montrose
                        </p>

                        <h1 class="privacy-policy__title">
                            SMS Privacy Policy
                        </h1>
                    </header>

                    <div class="privacy-policy__introduction">
                        <p>
                            At ChòpnBlọk Montrose, we are committed to protecting
                            your privacy and maintaining transparency in how we
                            collect and use your information. This SMS Privacy
                            Policy outlines the purpose of collecting your
                            information, what we collect, and how it is
                            protected.
                        </p>

                        <p>
                            Your information is used solely by ChòpnBlọk
                            Montrose for operational communication.
                        </p>

                        <p class="privacy-policy__important">
                            We do not share, sell, or distribute your mobile
                            information with any third parties for marketing or
                            promotional purposes.
                        </p>
                    </div>

                    <div class="privacy-policy__sections">
                        <article
                            v-for="section in policySections"
                            :key="section.title"
                            class="privacy-policy__row"
                        >
                            <div class="privacy-policy__heading-column">
                                <h2 class="privacy-policy__section-title">
                                    {{ section.title }}
                                </h2>
                            </div>

                            <div class="privacy-policy__content-column">
                                <template
                                    v-for="(block, index) in section.content"
                                    :key="`${section.title}-${index}`"
                                >
                                    <p
                                        v-if="block.type === 'paragraph'"
                                        class="privacy-policy__paragraph"
                                    >
                                        {{ block.text }}
                                    </p>

                                    <ul
                                        v-else-if="block.type === 'list'"
                                        class="privacy-policy__list"
                                    >
                                        <li
                                            v-for="item in block.items"
                                            :key="item"
                                        >
                                            {{ item }}
                                        </li>
                                    </ul>

                                    <p
                                        v-else-if="block.type === 'strong'"
                                        class="privacy-policy__paragraph privacy-policy__paragraph--strong"
                                    >
                                        {{ block.text }}
                                    </p>

                                    <p
                                        v-else-if="block.type === 'html'"
                                        class="privacy-policy__paragraph"
                                        v-html="block.text"
                                    />
                                </template>
                            </div>
                        </article>
                    </div>

                    <div class="privacy-policy__closing">
                        <h2>
                            Please View Our Full Privacy Policy Above
                        </h2>
                    </div>
                </div>
            </section>
        </main>
    </PublicLayout>
</template>