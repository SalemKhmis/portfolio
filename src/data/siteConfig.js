const env = import.meta.env;

const email = env.VITE_CONTACT_EMAIL || 'contact@salemkhmis-pottery.example';
const whatsappDisplay = env.VITE_WHATSAPP_DISPLAY || '+216 00 000 000';
const whatsappUrl = env.VITE_WHATSAPP_URL || 'https://wa.me/21600000000';
const linkedinUrl = env.VITE_LINKEDIN_URL || 'https://www.linkedin.com/in/salem-khmis-placeholder';
const instagramUrl = env.VITE_INSTAGRAM_URL || 'https://www.instagram.com/l_art_de_poterie';

export const siteConfig = {
    defaultLocale: 'en',
    siteUrl: (env.VITE_SITE_URL || (typeof window !== 'undefined' ? window.location.origin : 'https://portfolio-salem-khmis.vercel.app')).replace(/\/$/, ''),
    locales: {
        en: { code: 'en', name: 'English', native: 'English', dir: 'ltr', ogLocale: 'en_US' },
        fr: { code: 'fr', name: 'French', native: 'Français', dir: 'ltr', ogLocale: 'fr_FR' },
        ar: { code: 'ar', name: 'Arabic', native: 'العربية', dir: 'rtl', ogLocale: 'ar_TN' },
    },
    contact: {
        email,
        email_is_placeholder: email === 'contact@salemkhmis-pottery.example',
        whatsapp_display: whatsappDisplay,
        whatsapp_url: whatsappUrl,
        whatsapp_is_placeholder: whatsappDisplay === '+216 00 000 000',
        linkedin_url: linkedinUrl,
        linkedin_is_placeholder: linkedinUrl === 'https://www.linkedin.com/in/salem-khmis-placeholder',
        instagram_url: instagramUrl,
        instagram_handle: '@l_art_de_poterie',
        cv_path: '/media/cv/Salem-Khmis-CV.pdf',
        cv_filename: 'Salem-Khmis-Potter-CV.pdf',
        cv_is_placeholder: false,
    },
    formDelivery: {
        web3formsKey: (env.VITE_WEB3FORMS_KEY || '').trim(),
        formspreeEndpoint: (env.VITE_FORMSPREE_ENDPOINT || '').trim(),
    },
};

export const supportedLocales = Object.keys(siteConfig.locales);
