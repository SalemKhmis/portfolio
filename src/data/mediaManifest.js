/**
 * Centralized asset manifest for all images, videos, poster frames, and CV PDF.
 *
 * Authentic workshop photos & videos provided by Salem Khmis are marked with
 * `is_placeholder: false`. Remaining illustrative stock slots stay marked
 * `is_placeholder: true` until additional authentic photos are added.
 */
export const mediaManifest = {
    hero: {
        // Real workshop wheel-throwing video of Salem Khmis
        video: '/media/videos/hero/pottery-wheel-hero.mp4',
        videoPoster: '/media/images/hero/hero-video-poster.jpg',
        // Real wide workshop floor photograph (used as backdrop & Open Graph preview)
        poster: '/media/images/hero/hero-pottery-wheel.jpg',
        secondary: '/media/images/hero/ceramic-workshop-craft.jpg',
        is_placeholder: false,
    },
    about: {
        // Real portrait of Salem Khmis shaping a large ceramic vessel at the wheel
        portrait: '/media/images/about/artisan-shaping-clay.jpg',
        // Real photograph of Salem's hand-pierced two-handled ceramic amphorae
        studio: '/media/images/about/clay-studio-shelf.jpg',
        is_placeholder: false,
    },
    experience: {
        // Real portrait of Salem Khmis at the wheel in front of pottery shelves
        maher_khmis: '/media/images/experience/family-workshop.jpg',
        // Real Art de Porterie workshop production floor
        art_de_porterie: '/media/images/experience/workshop-management.jpg',
        is_placeholder: false,
    },
    teaching: {
        // Real action photograph of Salem shaping a tall two-tier vessel with a rib
        primary: '/media/images/teaching/pottery-training.jpg',
        // PLACEHOLDER: Secondary teaching demonstration stock visual
        secondary: '/media/images/teaching/wheel-demonstration.jpg',
        is_placeholder: false,
    },
    production: {
        // Real multi-tier drying racks full of uniform wheel-thrown pots
        primary: '/media/images/production/workshop-kiln-production.jpg',
        // PLACEHOLDER: Secondary batch ceramic cups stock visual
        secondary: '/media/images/production/batch-ceramic-cups.jpg',
        is_placeholder: false,
    },
    processStages: {
        clay_preparation: {
            // PLACEHOLDER
            image: '/media/images/process/stage-1-clay-preparation.jpg',
            video: null,
            is_placeholder: true,
        },
        centering: {
            // PLACEHOLDER
            image: '/media/images/process/stage-2-centering-clay.jpg',
            video: null,
            is_placeholder: true,
        },
        wheel_throwing: {
            // Real close-up wheel-throwing video & poster frame
            image: '/media/images/process/stage-3-wheel-throwing.jpg',
            video: '/media/videos/process/wheel-throwing-process.mp4',
            is_placeholder: false,
        },
        finishing: {
            // Real rib shaping & detailing photograph
            image: '/media/images/process/stage-4-finishing-detailing.jpg',
            video: null,
            is_placeholder: false,
        },
        drying: {
            // Real workshop drying racks photograph
            image: '/media/images/process/stage-5-drying-preparation.jpg',
            video: null,
            is_placeholder: false,
        },
        firing: {
            // Real finished glazed sculpted tall vases photograph
            image: '/media/images/process/stage-6-firing-results.jpg',
            video: null,
            is_placeholder: false,
        },
    },
    portfolioItems: [
        { id: 'wheel-amphora', category: 'wheel_throwing', image: '/media/images/portfolio/wheel-throwing/wheel-thrown-vessel.jpg', is_placeholder: false },
        { id: 'wheel-bowl-set', category: 'wheel_throwing', image: '/media/images/portfolio/wheel-throwing/wheel-thrown-bowls.jpg', is_placeholder: false },
        { id: 'handmade-tableware', category: 'handmade_ceramics', image: '/media/images/portfolio/handmade-ceramics/handmade-tableware.jpg', is_placeholder: true },
        { id: 'traditional-pitcher', category: 'handmade_ceramics', image: '/media/images/portfolio/handmade-ceramics/traditional-pitcher.jpg', is_placeholder: false },
        { id: 'sculptural-vase', category: 'vases_decorative', image: '/media/images/portfolio/vases-decorative/tall-terracotta-vase.jpg', is_placeholder: false },
        { id: 'textured-decor-vessel', category: 'vases_decorative', image: '/media/images/portfolio/vases-decorative/decorative-ceramic-vase.jpg', is_placeholder: false },
        { id: 'terracotta-planters', category: 'flower_pots', image: '/media/images/portfolio/flower-pots/terracotta-flower-pots.jpg', is_placeholder: false },
        { id: 'garden-planter-large', category: 'flower_pots', image: '/media/images/portfolio/flower-pots/large-ceramic-planter.jpg', is_placeholder: true },
        { id: 'artisan-coffee-mugs', category: 'ceramic_mugs', image: '/media/images/portfolio/ceramic-mugs/handmade-ceramic-mugs.jpg', is_placeholder: true },
        { id: 'stoneware-mug-series', category: 'ceramic_mugs', image: '/media/images/portfolio/ceramic-mugs/glazed-mug-collection.jpg', is_placeholder: true },
        { id: 'custom-client-series', category: 'custom_designs', image: '/media/images/portfolio/custom-designs/custom-ceramic-prototype.jpg', is_placeholder: true },
        { id: 'bespoke-hospitality-ware', category: 'custom_designs', image: '/media/images/portfolio/custom-designs/custom-hospitality-ceramics.jpg', is_placeholder: true },
        { id: 'workshop-batch-drying', category: 'workshop_production', image: '/media/images/portfolio/workshop-production/batch-drying-racks.jpg', is_placeholder: false },
        { id: 'workshop-team-craft', category: 'workshop_production', image: '/media/images/portfolio/workshop-production/workshop-production-line.jpg', is_placeholder: false },
    ],
};
