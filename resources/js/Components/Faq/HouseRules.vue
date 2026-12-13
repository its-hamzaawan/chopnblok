<script setup>
import { Link } from '@inertiajs/vue3';

const houseRules = [
    {
        title: 'Reservations & Walk-Ins',
        items: [
            {
                text: 'Reservations are highly recommended, especially during peak hours.',
            },
            {
                text: 'Walk-ins are welcome, but seating is subject to availability.',
            },
        ],
    },
    {
        title: 'Parking',
        items: [
            {
                text: 'Parking is free and subject to availability.',
            },
            {
                text: 'We offer free self parking in our adjacent and front parking lot unless otherwise marked by valet.',
            },
            {
                text: 'Valet parking is complimentary when available.',
            },
            {
                text: 'We assume no liability for damage, injury, or theft in any case.',
            },
        ],
    },
    {
        title: 'Dining Time Limit',
        items: [
            {
                text: 'Each table has a 90-minute dining limit to ensure all guests can enjoy the ChòpnBlọk experience.',
            },
            {
                text: 'Dining times may be extended if there is no immediate reservation after yours.',
            },
        ],
    },
    {
        title: 'Large Parties',
        items: [
            {
                text: 'Parties of 6 or more are encouraged to book in advance.',
            },
            {
                type: 'large-party-contact',
            },
        ],
    },
    {
        title: 'Outside Food & Cakes',
        items: [
            {
                text: 'No outside food or beverages are allowed.',
            },
            {
                text: 'Birthday cakes incur a $25 fee but cannot be cut by staff.',
            },
        ],
    },
    {
        title: 'Smoke-Free Environment',
        items: [
            {
                text: 'ChòpnBlọk is a 100% smoke-free establishment, including vaping.',
            },
        ],
    },
    {
        title: 'Pets',
        items: [
            {
                text: 'Pets are not allowed inside, but well-behaved pets are welcome on the patio.',
            },
            {
                text: 'Service animals are always permitted in accordance with the law.',
            },
        ],
    },
    {
        title: 'Service Charge/Gratuity',
        items: [
            {
                text: 'A 20% service charge is automatically applied to parties of 6 or more.',
            },
        ],
    },
    {
        title: 'Allergies & Dietary Restrictions',
        items: [
            {
                text: 'Please inform your server of any allergies or dietary restrictions when placing your order to ensure safety.',
            },
        ],
    },
    {
        title: 'Order Modifications',
        items: [
            {
                text: 'Our dishes are rooted in tradition and feasible modifications are welcome; however, some may be limited due to our recipes and cooking techniques.',
            },
        ],
    },
    {
        title: 'Kids Policy',
        items: [
            {
                text: 'Children are always welcome! We kindly ask parents to supervise their children at all times and include children in their reservation counts.',
            },
        ],
    },
    {
        title: 'Refund Policy',
        items: [
            {
                text: 'All sales are final once food is prepared and served.',
            },
        ],
    },
    {
        title: 'Respecting the Space',
        items: [
            {
                text: 'We believe hospitality is a shared experience — please treat our staff and fellow guests with kindness and respect.',
            },
        ],
    },
    {
        title: 'Photography & Content Creation',
        items: [
            {
                text: 'Personal photography is welcome! Please be mindful not to disrupt the dining experience of others.',
            },
            {
                text: 'Tripods or excessive equipment are not permitted without prior approval.',
            },
        ],
    },
    {
        title: 'Catering & Large Orders',
        items: [
            {
                text: 'Catering orders require 48 hours advance notice and may require a deposit.',
            },
            {
                type: 'catering-contact',
            },
        ],
    },
    {
        title: 'Late Arrivals & No-Shows',
        items: [
            {
                text: 'Reservations are held for 15 minutes before being released.',
            },
        ],
    },
    {
        title: 'Separate Checks',
        items: [
            {
                text: 'We allow up to 4 separate checks per table to maintain efficiency.',
            },
        ],
    },
    {
        title: 'To-Go Orders',
        items: [
            {
                type: 'to-go-orders',
            },
        ],
    },
    {
        title: 'Lost & Found',
        items: [
            {
                text: 'ChòpnBlọk is not responsible for lost or stolen items. Items left behind will be held for 48 hours before being discarded or donated.',
            },
        ],
    },
    {
        title: 'Payment Methods',
        items: [
            {
                text: 'We are a cashless establishment, accepting credit cards, debit cards, and digital payments only.',
            },
        ],
    },
    {
        title: 'Last Seating',
        items: [
            {
                text: 'The kitchen closes 15 minutes before the posted restaurant closing time.',
            },
        ],
    },
];
</script>

<template>
    <section
        class="house-rules"
        aria-labelledby="house-rules-title"
    >
        <div class="house-rules__container">
            <header class="house-rules__header">
                <h1
                    id="house-rules-title"
                    class="house-rules__title"
                >
                    ChòpnBlọk’s House Rules
                </h1>

                <p class="house-rules__introduction">
                    At ChòpnBlọk, we are honored to share the warmth and flavors
                    of West African culture with every guest. Our mission is to
                    create a vibrant dining experience where community,
                    hospitality, and great food come together. Thank you for
                    choosing to dine with us!
                </p>
            </header>

            <div class="house-rules__list">
                <section
                    v-for="rule in houseRules"
                    :key="rule.title"
                    class="house-rules__section"
                >
                    <h2 class="house-rules__section-title">
                        {{ rule.title }}
                    </h2>

                    <ul class="house-rules__items">
                        <li
                            v-for="(item, index) in rule.items"
                            :key="`${rule.title}-${index}`"
                            class="house-rules__item"
                        >
                            <template v-if="item.type === 'large-party-contact'">
                                For parties 6+ please contact the restaurant via
                                phone
                                <a href="tel:+18329624500">
                                    832-962-4500
                                </a>
                                or email
                                <a href="mailto:rsvp@chopnblok.co">
                                    rsvp@chopnblok.co
                                </a>
                            </template>

                            <template v-else-if="item.type === 'catering-contact'">
                                Contact our catering team at
                                <a href="mailto:catering@chopnblok.co">
                                    catering@chopnblok.co
                                </a>
                                or place party tray orders
                                <Link href="/order">
                                    online
                                </Link>
                            </template>

                            <template v-else-if="item.type === 'to-go-orders'">
                                To-go orders can be placed
                                <Link href="/order">
                                    online
                                </Link>,
                                via phone
                                <a href="tel:+18329624500">
                                    832-962-4500
                                </a>
                                or in person.
                            </template>

                            <template v-else>
                                {{ item.text }}
                            </template>
                        </li>
                    </ul>
                </section>
            </div>

            <div class="house-rules__closing">
                <p class="house-rules__closing-message">
                    We can’t wait to see you at our Montrose location and have
                    you dine with us!
                </p>

                <Link
                    href="/reservations"
                    class="house-rules__reservation-link"
                >
                    Make a reservation here
                </Link>
            </div>
        </div>
    </section>
</template>