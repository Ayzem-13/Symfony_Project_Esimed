import { startStimulusApp } from '@symfony/stimulus-bundle';
import RequirementFormController from './controllers/requirement-form_controller.js';

const app = startStimulusApp();
app.register('requirement-form', RequirementFormController);
