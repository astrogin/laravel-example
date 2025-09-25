import Init from '../init.vue';
import DatePicker from 'vuejs-datepicker';
import Alert from '../components/Alert.vue';

//forms
import StudioStaffForm from '../components/forms/studio/Staff.vue';
import StudioPhoneForm from '../components/forms/studio/Phone.vue';
import StudioCertificateForm from '../components/forms/studio/Certificates.vue';
import StudioEditForm from '../components/forms/studio/Edit.vue';
import StudioCreateForm from '../components/forms/studio/Create.vue';

import AddressAutoComplete from '../components/forms/AddressAutoComplete.vue';
import Popover from '../components/Popover.vue';
import CheckboxSelectAll from '../components/forms/CheckboxSelectAll.vue';

import EventCreateForm from '../components/forms/event/Create.vue';
import EventEditForm from '../components/forms/event/Edit.vue';

import ReservePerformances from '../components/forms/event/ReservePerformances.vue';
import PerformanceCreateForm from '../components/forms/performance/Create.vue';
import PerformanceEditForm from '../components/forms/performance/Edit.vue';

import StudentEditForm from '../components/forms/student/Edit.vue';
import StudentCreateForm from '../components/forms/student/Create.vue';
import FamilyCreateForm from '../components/forms/student/FamilyCreate.vue';
import FamilyEditForm from '../components/forms/student/FamilyEdit.vue';

import EmailTemplateCreateForm from '../components/forms/emailTemplate/Create.vue';
import EmailTemplateEditForm from '../components/forms/emailTemplate/Edit.vue';

import CostForm from '../components/forms/costs/Cost.vue';
import ReleaseForm from '../components/forms/ReleaseForm.vue';
//tables
import Students from '../components/tables/students/Students.vue';
import Families from '../components/tables/students/Families.vue';
import StudiosList from '../components/tables/studios/Studios.vue';
import Events from '../components/tables/events/Events.vue';
import EmailTemplate from '../components/tables/EmailTemplate.vue';
import Costs from '../components/tables/costs/Costs.vue';
import Performances from '../components/tables/performances/Performances.vue';
import Cart from '../components/tables/cart/Carts.vue';
import Payments from '../components/tables/payments/Payments.vue';

const components = {
  Init,
  DatePicker,
  AddressAutoComplete,
  Popover,
  CheckboxSelectAll,
  Alert,

  StudioStaffForm,
  StudioPhoneForm,
  StudioCertificateForm,
  StudioEditForm,
  StudioCreateForm,
  StudiosList,

  Students,
  Families,
  StudentEditForm,
  StudentCreateForm,
  FamilyCreateForm,
  FamilyEditForm,

  EventCreateForm,
  EventEditForm,
  ReservePerformances,
  PerformanceCreateForm,
  PerformanceEditForm,
  Performances,
  Events,

  EmailTemplate,
  EmailTemplateCreateForm,
  EmailTemplateEditForm,

  Cart,

  Payments,

  CostForm,
  Costs,
  ReleaseForm,
};

export default components;