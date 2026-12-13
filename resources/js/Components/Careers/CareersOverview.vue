<script setup>
const workBenefits = [
    {
        title: 'Cultural Immersion',
        description:
            'Be a part of a team that celebrates and shares the rich culinary heritage of West Africa.',
    },
    {
        title: 'Dynamic Environment',
        description:
            'Work in a vibrant restaurant where creativity and collaboration thrive.',
    },
    {
        title: 'Growth Opportunities',
        description:
            'We believe in nurturing talent and providing opportunities for personal and professional growth.',
    },
    {
        title: 'Community Impact',
        description:
            'Join a brand that values community engagement and making a difference through food.',
    },
];

const jobLocations = [
    {
        id: 'montrose',
        name: 'Montrose Location',
        positions: [
            {
                title: 'Host',
                url: 'https://docs.google.com/document/d/1LK7yzKgSedPQtKiL4dpJMyb_Mw0XRZodvy00kcaQubM/edit?usp=sharing',
            },
            {
                title: 'Bussers/Runner',
                url: 'https://docs.google.com/document/d/1VSY7NXQFi_NCREyhyCGWLF_ZzA33DJ3MPwl9edlftdg/edit?usp=sharing',
            },
            {
                title: 'Food Prep/Dishwasher',
                url: 'https://docs.google.com/document/d/1-AQAHJzqIaxdO2wv1WKrwmMTctBpnwAo-iIZoT7M8gk/edit?usp=sharing',
            },
            {
                title: 'Server',
                url: 'https://docs.google.com/document/d/1xH4qDN27XugUiTa-1bVp1dePowfXf5phXR7sV7wjoA0/edit?usp=sharing',
            },
            {
                title: 'Bartender',
                url: 'https://docs.google.com/document/d/1N9LlWTcmRUKtgtkvWkkEPG82C_hBnMEsKbZllP6y0kk/edit?usp=sharing',
            },
            {
                title: 'Food Runner/Barback/Busser',
                url: 'https://docs.google.com/document/d/13FvQh7Ga8MtanhcTuw-BUXbdQsVSe81pgxcr4LlGU38/edit?usp=sharing',
            },
        ],
    },
    {
        id: 'post',
        name: 'Post Location',
        positions: [
            {
                title: 'Server',
                url: 'https://docs.google.com/document/d/1t2EC_govPHa_RoiCTmBooniv9ElOdeAboVs0I9YudPY/edit?usp=sharing',
            },
        ],
    },
];

const candidateQualities = [
    {
        title: 'Team Players',
        description:
            'We value collaboration and support in our kitchen and dining areas.',
    },
    {
        title: 'Strong Work Ethic',
        description:
            'Reliability, punctuality, and a commitment to delivering excellence in every dish and interaction.',
    },
    {
        title: 'Positive Attitude',
        description:
            'A friendly and welcoming demeanor that makes both our team and guests feel at home.',
    },
];

const applicationUrl = 'https://forms.gle/jaDkhYPLA5eVoWeL9';

const isExternalUrl = (url) => /^https?:\/\//i.test(url);
</script>

<template>
    <section
        class="careers-overview"
        aria-labelledby="careers-heading"
    >
        <div class="careers-overview__container">
            <header class="careers-overview__header">
                <h1
                    id="careers-heading"
                    class="careers-overview__heading"
                >
                    <span>Join the ChòpnBlọk</span>
                    <span>Family</span>
                </h1>
            </header>

            <div class="careers-overview__introduction">
                <p>
                    At ChòpnBlọk, we believe in the power of community,
                    culture, and cuisine. Our purpose is to share the beauty of
                    West African culture through foods that reshape society’s
                    daily routine and we’re looking for passionate individuals
                    to join us on this journey.
                </p>

                <p class="careers-overview__subheading">
                    Why Work at ChòpnBlọk?
                </p>

                <ul class="careers-overview__benefits">
                    <li
                        v-for="benefit in workBenefits"
                        :key="benefit.title"
                    >
                        <strong>{{ benefit.title }}:</strong>
                        {{ benefit.description }}
                    </li>
                </ul>
            </div>

            <div class="careers-overview__positions">
                <h2 class="careers-overview__section-heading">
                    Open Positions
                </h2>

                <p class="careers-overview__positions-intro">
                    We’re always on the lookout for enthusiastic individuals to
                    join our team. Whether you’re a seasoned professional or
                    just starting out, we offer a variety of roles to suit
                    different skills and experiences. Here are some of the
                    positions we’re currently hiring for:
                </p>

                <section
                    v-for="location in jobLocations"
                    :key="location.id"
                    class="careers-location"
                    :aria-labelledby="`careers-location-${location.id}`"
                >
                    <h3
                        :id="`careers-location-${location.id}`"
                        class="careers-location__heading"
                    >
                        {{ location.name }}:
                    </h3>

                    <ul class="careers-location__positions">
                        <li
                            v-for="position in location.positions"
                            :key="position.title"
                        >
                            <span>{{ position.title }}:</span>

                            <a
                                :href="position.url"
                                class="careers-overview__text-link"
                                :target="
                                    isExternalUrl(position.url)
                                        ? '_blank'
                                        : undefined
                                "
                                :rel="
                                    isExternalUrl(position.url)
                                        ? 'noopener noreferrer'
                                        : undefined
                                "
                            >
                                Click here for a detailed description
                            </a>
                        </li>
                    </ul>
                </section>

                <section
                    class="careers-qualities"
                    aria-labelledby="candidate-qualities-heading"
                >
                    <h3
                        id="candidate-qualities-heading"
                        class="careers-location__heading"
                    >
                        What We’re Looking For
                    </h3>

                    <ul class="careers-qualities__list">
                        <li
                            v-for="quality in candidateQualities"
                            :key="quality.title"
                        >
                            <em>{{ quality.title }}:</em>
                            {{ quality.description }}
                        </li>
                    </ul>
                </section>
            </div>

            <div class="careers-overview__application">
                <p>
                    Ready to join the ChòpnBlọk family? We’d love to hear from
                    you! To apply, please

                    <a
                        :href="applicationUrl"
                        class="careers-overview__text-link careers-overview__application-link"
                    >
                        Click Here
                    </a>
                </p>

                <p>
                    Be sure to tell us why you’re passionate about joining our
                    team!
                </p>
            </div>
        </div>
    </section>
</template>