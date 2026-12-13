<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import CartIcon from '@/Components/Site/CartIcon.vue';

defineProps({
    activePage: {
        type: String,
        default: '',
    },
});

const mobileMenuOpen = ref(false);

const leftNavigation = [
    {
        key: 'about',
        label: 'ABOUT',
        href: '/about',
    },
    {
        key: 'reservations',
        label: 'RESERVATIONS',
        href: '/reservations',
    },
    {
        key: 'press',
        label: 'PRESS',
        href: '/press',
    },
    {
        key: 'menu',
        label: 'MENU',
        href: '/menu',
    },
    {
        key: 'order',
        label: 'ORDER/CATERING',
        href: '/order',
    },
];

const rightNavigation = [
    {
        key: 'gift-card',
        label: 'GIFT CARD',
        href: '/gift-card',
    },
    {
        key: 'insiders',
        label: 'INSIDERS',
        href: '/insiders',
    },
    {
        key: 'careers',
        label: 'CAREERS',
        href: '/careers',
    },
    {
        key: 'contact',
        label: 'CONTACT',
        href: '/contact',
    },
];

const closeMobileMenu = () => {
    mobileMenuOpen.value = false;
};
</script>

<template>
    <header class="site-header">
        <div class="site-header-inner">
            <!-- Desktop left navigation -->
            <nav
                class="desktop-navigation desktop-navigation-left"
                aria-label="Primary navigation"
            >
                <div class="navigation-row">
                    <Link
                        v-for="item in leftNavigation.slice(0, 3)"
                        :key="item.key"
                        :href="item.href"
                        class="site-navigation-link"
                        :class="{
                            'site-navigation-link-active':
                                activePage === item.key,
                        }"
                    >
                        {{ item.label }}
                    </Link>
                </div>

                <div class="navigation-row navigation-row-bottom">
                    <Link
                        v-for="item in leftNavigation.slice(3)"
                        :key="item.key"
                        :href="item.href"
                        class="site-navigation-link"
                        :class="{
                            'site-navigation-link-active':
                                activePage === item.key,
                        }"
                    >
                        {{ item.label }}
                    </Link>
                </div>
            </nav>

            <!-- Center logo -->
            <Link
                href="/"
                class="site-logo-link"
                aria-label="ChopnBlok homepage"
            >
                <img
                    src="/images/brand/chopnblok-logo.webp"
                    alt="ChopnBlok"
                    class="site-logo"
                />
            </Link>

            <!-- Desktop right navigation -->
            <nav
                class="desktop-navigation desktop-navigation-right"
                aria-label="Secondary navigation"
            >
                <div class="navigation-row navigation-row-right">
                    <Link
                        v-for="item in rightNavigation.slice(0, 2)"
                        :key="item.key"
                        :href="item.href"
                        class="site-navigation-link"
                        :class="{
                            'site-navigation-link-active':
                                activePage === item.key,
                        }"
                    >
                        {{ item.label }}
                    </Link>

                    <Link
                        href="/cart"
                        class="site-cart-link"
                        aria-label="Open shopping cart"
                    >
                        <CartIcon :count="0" />
                    </Link>
                </div>

                <div
                    class="navigation-row navigation-row-bottom navigation-row-right"
                >
                    <Link
                        v-for="item in rightNavigation.slice(2)"
                        :key="item.key"
                        :href="item.href"
                        class="site-navigation-link"
                        :class="{
                            'site-navigation-link-active':
                                activePage === item.key,
                        }"
                    >
                        {{ item.label }}
                    </Link>
                </div>
            </nav>

            <!-- Mobile controls -->
            <div class="mobile-header-controls">
                <Link
                    href="/cart"
                    class="mobile-cart-link"
                    aria-label="Open shopping cart"
                >
                    <CartIcon :count="0" />
                </Link>

                <button
                    type="button"
                    class="mobile-menu-button"
                    :aria-expanded="mobileMenuOpen"
                    aria-label="Toggle navigation menu"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                >
                    <span
                        class="mobile-menu-line"
                        :class="{ 'mobile-menu-line-first-open': mobileMenuOpen }"
                    ></span>

                    <span
                        class="mobile-menu-line"
                        :class="{ 'mobile-menu-line-second-open': mobileMenuOpen }"
                    ></span>

                    <span
                        class="mobile-menu-line"
                        :class="{ 'mobile-menu-line-third-open': mobileMenuOpen }"
                    ></span>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <Transition name="mobile-navigation">
            <nav
                v-if="mobileMenuOpen"
                class="mobile-navigation"
                aria-label="Mobile navigation"
            >
                <Link
                    v-for="item in [...leftNavigation, ...rightNavigation]"
                    :key="item.key"
                    :href="item.href"
                    class="mobile-navigation-link"
                    :class="{
                        'mobile-navigation-link-active':
                            activePage === item.key,
                    }"
                    @click="closeMobileMenu"
                >
                    {{ item.label }}
                </Link>
            </nav>
        </Transition>
    </header>
</template>