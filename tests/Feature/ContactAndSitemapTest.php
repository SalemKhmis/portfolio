<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactAndSitemapTest extends TestCase
{
    public function test_contact_form_sends_mail_and_flashes_localized_success(): void
    {
        foreach (['en', 'fr', 'ar'] as $locale) {
            Mail::fake();

            $response = $this->from("/{$locale}/contact")->post("/{$locale}/contact", [
                'name' => 'Jean Dupont',
                'email' => 'jean@ceramic-factory.example',
                'company' => 'Atelier Céramique Lyon',
                'country' => 'France',
                'subject' => 'Potter Workshop Manager Role',
                'message' => 'We would like to discuss a full-time pottery production opportunity.',
                'website' => '',
            ]);

            $response->assertRedirect("/{$locale}/contact");
            $response->assertSessionHas('success', trans('portfolio.contact.form.success_message', [], $locale));

            Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail) use ($locale) {
                return $mail->hasTo(config('portfolio.contact.email'))
                    && $mail->hasReplyTo('jean@ceramic-factory.example')
                    && $mail->localeCode === $locale
                    && $mail->inquiry['name'] === 'Jean Dupont';
            });
        }
    }

    public function test_contact_form_validates_required_fields_with_localized_errors(): void
    {
        $response = $this->from('/fr/contact')->post('/fr/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'country' => '',
            'subject' => '',
            'message' => 'short',
        ]);

        $response->assertRedirect('/fr/contact');
        $response->assertSessionHasErrors(['name', 'email', 'country', 'subject', 'message']);
    }

    public function test_contact_form_honeypot_blocks_bot_email_dispatch(): void
    {
        Mail::fake();

        $response = $this->from('/en/contact')->post('/en/contact', [
            'name' => 'Spam Bot',
            'email' => 'bot@spam.example',
            'country' => 'Nowhere',
            'subject' => 'Automated message',
            'message' => 'This is a bot submission filling the honeypot field.',
            'website' => 'https://spam.example',
        ]);

        $response->assertRedirect('/en/contact');
        $response->assertSessionHas('success');
        Mail::assertNothingSent();
    }

    public function test_sitemap_xml_lists_all_localized_pages_and_hreflangs(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $this->assertStringStartsWith('application/xml', (string) $response->headers->get('Content-Type'));

        $content = $response->getContent();
        $this->assertStringContainsString('<urlset', $content);
        $this->assertStringContainsString(url('/en'), $content);
        $this->assertStringContainsString(url('/fr/portfolio'), $content);
        $this->assertStringContainsString(url('/ar/teaching'), $content);
        $this->assertStringContainsString('hreflang="x-default"', $content);
    }
}
