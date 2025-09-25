<?php

use Illuminate\Database\Seeder;

class ContentTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Content::create([
            'type' => 'release_form',
            'description' => '<p>I, the below signed, on behalf of the parties hereby swear and attest that I and the above set forth dance studio, club, high school, or organization (collectively hereinafter “We” or “Our”) have all necessary and required permission and authorization of all necessary parents and/or guardians herein of all minors hereby registered and participating, and as such on behalf of said minors/participants fully release StarQuest International, its owners, directors, employees, agents, independent contractors, subsidiaries, parent corporations, and all affiliated entities (hereinafter collectively referred to as “StarQuest”) from any and all claims, damages, liability, loss of service, and causes of action of any kind including negligence or future negligence which may occur while participating in any activity connected with, or at, a StarQuest Event. This release is fully given as it is acknowledged that there are risks of physical injury associated with, arising out of and inherent to the activity of dance or attendance at a StarQuest Event. We, therefore with herein sworn to and attested legal authority do hereby voluntarily waive all right and/or causes of action as set forth above and knowingly assume the risk of any injury. </p>
             <p>We further hereby agree to indemnify StarQuest and hold StarQuest harmless of all liability, and hereby acknowledge that We knowingly and voluntarily by free will to assume full responsibility for all of our statements and attestations set forth above, for all legal positions We swear to possess, for all risks of physical injury arising out of active participation in the StarQuest event by any minor/participant, all allegations, claims, actions, suits, demands, damages, liabilities, obligations, losses, settlements, judgments, costs and expenses (including without limitation attorneys’ fees and costs) which arise out of, relate to or result for any act or ommission or false statement. </p>
             <p>We also give StarQuest permission and a worldwide royalty-free license to use any photos and/or videos of this competition and/or of any minor/participant for sales, advertising, media offerings, commercial entertainment and development purposes, TV, the Internet, the website, news coverage, or for providing to other media outlets for use in accordance with this agreement.</p>
             <p>Therefore, the minor/participant has Our attested legal authority to participate in StarQuest Events. We warrant that the information is complete and correct. We further release StarQuest of all liabilities associated with the minor/participants’ attendance at a StarQuest Event.</p>'
        ]);

        \App\Models\Content::insert([
            [
                'type' => 'entry_fees_pdf',
                'description' => 'https://register.starquestdance.local/pdfs/2019_SQ_Fees.pdf'
            ],
            [
                'type' => 'golden_ticket_pdf',
                'description' => 'https://register.starquestdance.local/pdfs/2019_Golden_Ticket.pdf'],
            [
                'type' => 'canadian_exchange_pdf',
                'description' => 'https://register.starquestdance.local/pdfs/2019_Canadian_Exchange.pdf'
            ],
        ]);
    }
}
