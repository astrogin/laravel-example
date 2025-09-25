<template>
  <div>
    <b-tabs pills card>
      <b-tab title="Regional Prices" active>
        <h2 class="text-center">Regional Full Price Fees</h2>
        <div class="table-responsive">
          <table class="table">
            <thead>
            <tr>
              <th scope="col">Division</th>
              <th scope="col">
                Full Price Fees
                <small class="form-text text-muted">
                  Credit Card or Cashiers Check <br>
                  On Site - 27-23 Days Prior To Event <br>
                </small>
              </th>
              <th scope="col">
                Early Bird Fees
                <small class="form-text text-muted">
                  Credit Card or Cashiers Check <br>
                  By 28 Day Deadline <br>
                  *Postmark date
                </small>
              </th>
              <th scope="col">
                Early Bird Plus Fees
                <small class="form-text text-muted">
                  Cashiers Check Only <br>
                  By 35 Day Deadline <br>
                  *Postmark date
                </small>
              </th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(value, index) in costs.regional.divisions">
              <th scope="row">{{ getDivisionName(index) }}</th>
              <td>$ {{ value.full_price.amount }}</td>
              <td>$ {{ value.early_bird.amount }}</td>
              <td>$ {{ value.early_bird_plus.amount }}</td>
            </tr>
            </tbody>
          </table>
        </div>
        <div class="text-center">
          <h4>Media Fee</h4>
          <small class="form-text text-muted">
            (Required)
          </small>
          <div class="table-responsive text-left">
            <table class="table">
              <thead>
              <tr>
                <th scope="col">Category</th>
                <th scope="col">Amount</th>
              </tr>
              </thead>
              <tbody>
              <tr>
                <th scope="row">Student: </th>
                <td>$ {{ costs.regional.media.media_fee_student.amount }}</td>
              </tr>
              <tr>
                <th scope="row">2nd Sibling: </th>
                <td>$ {{ costs.regional.media.media_fee_2nd_sibling.amount }}</td>
              </tr>
              <tr>
                <th scope="row">Add'l Siblings: </th>
                <td>$ {{ costs.regional.media.media_fee_add_sibling.amount }}</td>
              </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="text-center">
          <h3>Full Price Ancillary Fees</h3>
          <small class="form-text text-muted">(can not be discounted)</small>
          <p>Includes all Photos & Videos associated with each Dancer.</p>
          <div class="col-md-3 text-center d-inline-block align-top">
            <h4 class=" d-inline-block">* Photogenic</h4>
            <small class="form-text text-muted d-inline-block">
              (On Site Only)
            </small>
            <div class="table-responsive text-left">
              <table class="table">
                <thead>
                <tr>
                  <th scope="col">Category</th>
                  <th scope="col">Amount</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                  <th scope="row">First Photo: </th>
                  <td>$ {{ costs.regional.photo.first_photo.amount }}</td>
                </tr>
                <tr>
                  <th scope="row">Each Add'l: </th>
                  <td>$ {{ costs.regional.photo.next_photo.amount }}</td>
                </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="col-md-3 text-center d-inline-block align-top">
            <h4>* Title </h4>
            <div class="table-responsive text-left">
              <table class="table">
                <thead>
                <tr>
                  <th scope="col">Category</th>
                  <th scope="col">Amount</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                  <th scope="row">Pre-Registered: </th>
                  <td>$ {{ costs.regional.title.pre_registered.amount }}</td>
                </tr>
                <tr>
                  <th scope="row">On-Site: </th>
                  <td>$ {{ costs.regional.title.on_site.amount }}</td>
                </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="col-md-4 text-center d-inline-block">
            <h4>* Title</h4>
            <div class="table-responsive text-left">
              <table class="table">
                <thead>
                <tr>
                  <th scope="col">Category</th>
                  <th scope="col">Amount</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                  <th scope="row">EXT Solo & Duet/Trio <br> (Up to 3:15 Minutes): </th>
                  <td>$ {{ costs.regional.title.pre_registered.amount }}</td>
                </tr>
                <tr>
                  <th scope="row">EXT All Groups / Lines <br> (Up to 6:00 Minutes) per dancer: </th>
                  <td>$ {{ costs.regional.title.on_site.amount }}</td>
                </tr>
                <tr>
                  <th scope="row">* EXP All Groups / Lines / Mega-Lines <br> (Up to 8:00 Minutes) per dancer: </th>
                  <td>$ {{ costs.regional.title.on_site.amount }} <br></td>
                </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </b-tab>
      <b-tab title="Final Prices">
        <h2 class="text-center">Final Full Price Fees</h2>
        <div class="table-responsive">
          <table class="table">
            <thead>
            <tr>
              <th scope="col">Division</th>
              <th scope="col">
                Full Price Fees
                <small class="form-text text-muted">
                  Credit Card or Cashiers Check <br>
                  On Site - 27-23 Days Prior To Event <br>
                </small>
              </th>
              <th scope="col">
                Early Bird Fees
                <small class="form-text text-muted">
                  Credit Card or Cashiers Check <br>
                  By 28 Day Deadline <br>
                  *Postmark date
                </small>
              </th>
              <th scope="col">
                Early Bird Plus Fees
                <small class="form-text text-muted">
                  Cashiers Check Only <br>
                  By 35 Day Deadline <br>
                  *Postmark date
                </small>
              </th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(value, index) in costs.final.divisions">
              <th scope="row">{{ getDivisionName(index) }}</th>
              <td>$ {{ value.full_price.amount }}</td>
              <td>$ {{ value.early_bird.amount }}</td>
              <td>$ {{ value.early_bird_plus.amount }}</td>
            </tr>
            </tbody>
          </table>
        </div>
        <div class="text-center">
          <h4>Media Fee</h4>
          <small class="form-text text-muted">
            (Required)
          </small>
          <div class="table-responsive text-left">
            <table class="table">
              <thead>
              <tr>
                <th scope="col">Category</th>
                <th scope="col">Amount</th>
              </tr>
              </thead>
              <tbody>
              <tr>
                <th scope="row">Student: </th>
                <td>$ {{ costs.final.media.media_fee_student.amount }}</td>
              </tr>
              <tr>
                <th scope="row">2nd Sibling: </th>
                <td>$ {{ costs.final.media.media_fee_2nd_sibling.amount }}</td>
              </tr>
              <tr>
                <th scope="row">Add'l Siblings: </th>
                <td>$ {{ costs.final.media.media_fee_add_sibling.amount }}</td>
              </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="text-center">
          <h3>Full Price Ancillary Fees</h3>
          <small class="form-text text-muted">(can not be discounted)</small>
          <p>Includes all Photos & Videos associated with each Dancer.</p>
          <div class="col-md-3 text-center d-inline-block align-top">
            <h4 class=" d-inline-block">* Photogenic</h4>
            <small class="form-text text-muted d-inline-block">
              (On Site Only)
            </small>
            <div class="table-responsive text-left">
              <table class="table">
                <thead>
                <tr>
                  <th scope="col">Category</th>
                  <th scope="col">Amount</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                  <th scope="row">First Photo: </th>
                  <td>$ {{ costs.final.photo.first_photo.amount }}</td>
                </tr>
                <tr>
                  <th scope="row">Each Add'l: </th>
                  <td>$ {{ costs.final.photo.next_photo.amount }}</td>
                </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="col-md-3 text-center d-inline-block align-top">
            <h4>* Title </h4>
            <div class="table-responsive text-left">
              <table class="table">
                <thead>
                <tr>
                  <th scope="col">Category</th>
                  <th scope="col">Amount</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                  <th scope="row">Pre-Registered: </th>
                  <td>$ {{ costs.final.title.pre_registered.amount }}</td>
                </tr>
                <tr>
                  <th scope="row">On-Site: </th>
                  <td>$ {{ costs.final.title.on_site.amount }}</td>
                </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="col-md-4 text-center d-inline-block">
            <h4>* Title</h4>
            <div class="table-responsive text-left">
              <table class="table">
                <thead>
                <tr>
                  <th scope="col">Category</th>
                  <th scope="col">Amount</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                  <th scope="row">EXT Solo & Duet/Trio <br> (Up to 3:15 Minutes): </th>
                  <td>$ {{ costs.final.title.pre_registered.amount }}</td>
                </tr>
                <tr>
                  <th scope="row">EXT All Groups / Lines <br> (Up to 6:00 Minutes) per dancer: </th>
                  <td>$ {{ costs.final.title.on_site.amount }}</td>
                </tr>
                <tr>
                  <th scope="row">* EXP All Groups / Lines / Mega-Lines <br> (Up to 8:00 Minutes) per dancer: </th>
                  <td>$ {{ costs.final.title.on_site.amount }} <br></td>
                </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </b-tab>
    </b-tabs>
  </div>
</template>
<script>
  export default {
    props: {
      costs: {
        required: true,
      }
    },
    methods: {
      getDivisionName(index) {

        let additionalText = ' (per person)';

        if (index === 'duet_trio' || index === 'solo') {
          additionalText = ' (per entry)';
        }

        return index.replace('_', ' ').toUpperCase() + additionalText
      }
    }
  }
</script>