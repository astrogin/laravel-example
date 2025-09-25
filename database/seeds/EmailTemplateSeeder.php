<?php

use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $recp1 = new stdClass();
        $recp1->name = '@email';
        $recp2 = new stdClass();
        $recp2->name = '@conciergeemail';
        \App\Models\EmailTemplate::create([
            'name' => 'template name',
            'subject' => 'TEST subject',
            'description' => 'Studio Reservation (Golden)',
            'sender_name' => '@conciergename',
            'sender_address' => '@conciergeemail',
            'bcc_address' => '@email',
            'recipient_addresses' => [$recp1, $recp2],
            'template' => html_entity_decode('&lt;!DOCTYPE html&gt;
 &lt;html&gt;
 &lt;head&gt;
 &lt;/head&gt;
 &lt;body&gt;
 &lt;h1&gt;&lt;span style=&quot;font-size: 11px; font-weight: normal;&quot;&gt;@logo&lt;br /&gt;&lt;br /&gt;Hi @studioname ,&lt;/span&gt;&lt;/h1&gt;
 &lt;p style=&quot;font-size: 11px; font-weight: normal;&quot;&gt;We have made a complimentary reservation for your participation in the following event:&lt;/p&gt;
 &lt;p style=&quot;font-size: 11px; font-weight: normal;&quot;&gt;@compcity&lt;br /&gt;@compstartdate through @compenddate&lt;br /&gt;With &nbsp;@total_sum&nbsp;Entries Reserved for your studio.&nbsp;&lt;/p&gt;
 &lt;p&gt;&lt;span style=&quot;font-size: 11px; font-weight: normal;&quot;&gt;We have waived the normal $1000 Deposit for you, but please remember, the reserved space will be lost if your entries are not received and paid for at least @ev_days days before the event.&lt;br /&gt;&lt;br /&gt;We value and appreciate your participation and look forward to seeing you at the event.&nbsp;&lt;br /&gt;&lt;/span&gt;&lt;span style=&quot;font-size: 11px; font-weight: normal;&quot;&gt;If you need to make any changes to your reservation please email me at&nbsp;&lt;/span&gt;@conciergeemail&nbsp;&lt;span style=&quot;font-size: 11px; font-weight: normal;&quot;&gt;or call me&nbsp;at&nbsp;&lt;/span&gt;@conciergephone&nbsp;@conciergeext&lt;span style=&quot;font-size: 11px; font-weight: normal;&quot;&gt;.&lt;/span&gt;&lt;/p&gt;
 &lt;p style=&quot;font-size: 11px; font-weight: normal;&quot;&gt;Sincerely,&lt;/p&gt;
 &lt;p&gt;@conciergename&lt;/p&gt;
 &lt;/body&gt;
 &lt;/html&gt;')
        ]);
    }
}
