/**
 * Centralized asset manifest for all images, videos, poster frames, and CV PDF.
 *
 * IMPORTANT PLACEHOLDER GOVERNANCE:
 * All assets listed here currently point to temporary royalty-free stock pottery
 * visuals or generated placeholder files organized in public/media/.
 * Never present stock visuals as photographs of Salem Khmis or his actual workshop.
 * Replace each file in public/media/ with authentic photography/video while
 * keeping the same filenames or updating this manifest in one place.
 */
export const mediaManifest = {
    hero: {
        // PLACEHOLDER: Replace with authentic video of Salem Khmis throwing clay on the wheel
        video: '/media/videos/hero/pottery-wheel-hero.webm',
        // PLACEHOLDER: Replace with high-resolution workshop hero photograph
        poster: '/media/images/hero/hero-pottery-wheel.jpg',
        // PLACEHOLDER: Replace with secondary workshop showcase image
        secondary: '/media/images/hero/ceramic-workshop-craft.jpg',
        is_placeholder: true,
    },
    about: {
        // PLACEHOLDER: Replace with portrait of Salem Khmis working with clay in his workshop
        portrait: '/media/images/about/artisan-shaping-clay.jpg',
        // PLACEHOLDER: Replace with wide workshop shelves showing drying ceramic pieces
        studio: '/media/images/about/clay-studio-shelf.jpg',
        is_placeholder: true,
    },
    experience: {
        // PLACEHOLDER: Replace with archival/traditional pottery photo representing Maher Khmis Pottery
        maher_khmis: '/media/images/experience/family-workshop.jpg',
        // PLACEHOLDER: Replace with workshop team/production photo representing Art de Porterie
        art_de_porterie: '/media/images/experience/workshop-management.jpg',
        is_placeholder: true,
    },
    teaching: {
        // PLACEHOLDER: Replace with photo/video of Salem demonstrating wheel throwing to students
        primary: '/media/images/teaching/pottery-training.jpg',
        secondary: '/media/images/teaching/wheel-demonstration.jpg',
        is_placeholder: true,
    },
    production: {
        // PLACEHOLDER: Replace with photo of batch mug/pottery production racks in Salem's workshop
        primary: '/media/images/production/workshop-kiln-production.jpg',
        secondary: '/media/images/production/batch-ceramic-cups.jpg',
        is_placeholder: true,
    },
    processStages: {
        clay_preparation: {
            image: '/media/images/process/stage-1-clay-preparation.jpg',
            video: null,
            is_placeholder: true,
        },
        centering: {
            image: '/media/images/process/stage-2-centering-clay.jpg',
            video: '/media/videos/process/wheel-throwing-process.webm',
            is_placeholder: true,
        },
        wheel_throwing: {
            image: '/media/images/process/stage-3-wheel-throwing.jpg',
            video: null,
            is_placeholder: true,
        },
        finishing: {
            image: '/media/images/process/stage-4-finishing-detailing.jpg',
            video: null,
            is_placeholder: true,
        },
        drying: {
            image: '/media/images/process/stage-5-drying-preparation.jpg',
            video: null,
            is_placeholder: true,
        },
        firing: {
            image: '/media/images/process/stage-6-firing-results.jpg',
            video: null,
            is_placeholder: true,
        },
    },
    portfolioItems: [
        { id: 'wheel-amphora', category: 'wheel_throwing', image: '/media/images/portfolio/wheel-throwing/wheel-thrown-vessel.jpg', is_placeholder: true },
        { id: 'wheel-bowl-set', category: 'wheel_throwing', image: '/media/images/portfolio/wheel-throwing/wheel-thrown-bowls.jpg', is_placeholder: true },
        { id: 'handmade-tableware', category: 'handmade_ceramics', image: '/media/images/portfolio/handmade-ceramics/handmade-tableware.jpg', is_placeholder: true },
        { id: 'traditional-pitcher', category: 'handmade_ceramics', image: '/media/images/portfolio/handmade-ceramics/traditional-pitcher.jpg', is_placeholder: true },
        { id: 'sculptural-vase', category: 'vases_decorative', image: '/media/images/portfolio/vases-decorative/tall-terracotta-vase.jpg', is_placeholder: true },
        { id: 'textured-decor-vessel', category: 'vases_decorative', image: '/media/images/portfolio/vases-decorative/decorative-ceramic-vase.jpg', is_placeholder: true },
        { id: 'terracotta-planters', category: 'flower_pots', image: '/media/images/portfolio/flower-pots/terracotta-flower-pots.jpg', is_placeholder: true },
        { id: 'garden-planter-large', category: 'flower_pots', image: '/media/images/portfolio/flower-pots/large-ceramic-planter.jpg', is_placeholder: true },
        { id: 'artisan-coffee-mugs', category: 'ceramic_mugs', image: '/media/images/portfolio/ceramic-mugs/handmade-ceramic-mugs.jpg', is_placeholder: true },
        { id: 'stoneware-mug-series', category: 'ceramic_mugs', image: '/media/images/portfolio/ceramic-mugs/glazed-mug-collection.jpg', is_placeholder: true },
        { id: 'custom-client-series', category: 'custom_designs', image: '/media/images/portfolio/custom-designs/custom-ceramic-prototype.jpg', is_placeholder: true },
        { id: 'bespoke-hospitality-ware', category: 'custom_designs', image: '/media/images/portfolio/custom-designs/custom-hospitality-ceramics.jpg', is_placeholder: true },
        { id: 'workshop-batch-drying', category: 'workshop_production', image: '/media/images/portfolio/workshop-production/batch-drying-racks.jpg', is_placeholder: true },
        { id: 'workshop-team-craft', category: 'workshop_production', image: '/media/images/portfolio/workshop-production/workshop-production-line.jpg', is_placeholder: true },
    ],
};
