import './styles/app.css';

import { startStimulusApp } from '@symfony/stimulus-bridge';
import ChartjsController from '@symfony/ux-chartjs/dist/controller.js';

const app = startStimulusApp(require.context(
    '@symfony/stimulus-bridge/lazy-controller-loader!./controllers',
    true,
    /\.[jt]sx?$/
));

app.register('symfony--ux-chartjs--chart', ChartjsController);
