<script setup>
const characterValues = [
    {
        name: 'Fresh',
        statement: 'We deliver freshness that our diners can taste.',
        description:
            'Consistent with the integrity of traditional West African culinary practices, we only incorporate quality ingredients into our recipes. We strive to use ingredients that are natural, never frozen, and sourced as locally as possible.',
    },
    {
        name: 'Honest',
        statement:
            'We curate natural ingredients because it’s the right thing to do.',
        description:
            'Revering nature and embracing the outdoor elements is core to West African culinary culture. Cooking with natural ingredients enables us to serve tastier, healthier, higher-quality dishes. We cultivate ethical, sincere relationships throughout our value chain, standing true to our environment and our stakeholders.',
    },
    {
        name: 'Friendly',
        statement: 'Hospitality is our main course.',
        description:
            'The entire dining experience matters. We interact with customers, partners, team members, and all other stakeholders respectfully. We take pride in delivering exceptional hospitality and fostering a welcoming environment for all to enjoy and be at ease.',
    },
    {
        name: 'Flavorful',
        statement:
            'Our distinctive “flavor” is what makes us sincere.',
        description:
            'Our flavor spans beyond taste; it’s embedded in the way we operate. From the ingredients and culinary techniques that shape our dishes, to the way we approach our craft, we authentically create satisfying experiences.',
    },
];
</script>

<template>
    <section
        class="our-character"
        aria-labelledby="our-character-heading"
    >
        <div class="our-character__container">
            <header class="our-character__header">
                <h2
                    id="our-character-heading"
                    class="our-character__heading"
                >
                    Our Character
                </h2>

                <p class="our-character__intro">
                    Fresh...&nbsp; Honest...&nbsp; Friendly...&nbsp;
                    Flavorful...&nbsp; It’s that simple.
                </p>
            </header>

            <div class="our-character__values">
                <p
                    v-for="value in characterValues"
                    :key="value.name"
                    class="our-character__value"
                >
                    <strong class="our-character__value-title">
                        {{ value.name }}:
                        
                    </strong>
                      <strong class="our-character__value-title-state">
                        
                        {{ value.statement }}:
                    </strong>

                    <span
                        class="our-character__separator"
                        aria-hidden="true"
                    >
                        –
                    </span>

                    <span class="our-character__value-description">
                        {{ value.description }}
                    </span>
                </p>
            </div>
        </div>
    </section>
</template>