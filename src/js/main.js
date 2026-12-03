import '../css/app.css';
import '@fontsource/inter/400.css';
import '@fontsource/inter/500.css';
import '@fontsource/inter/600.css';
import '@fontsource/inter/700.css';
import '@fontsource/plus-jakarta-sans/600.css';
import '@fontsource/plus-jakarta-sans/700.css';
import 'material-symbols/outlined.css';

import Alpine from 'alpinejs';
import { dashStore } from './store.js';
import { overviewScreen } from './screens/overview.js';
import { fanpageScreen } from './screens/fanpage.js';
import { contentScreen } from './screens/content.js';
import { videoScreen } from './screens/video.js';
import { adsScreen } from './screens/ads.js';
import { inboxScreen } from './screens/inbox.js';
import { teamScreen } from './screens/team.js';
import { campaignsScreen } from './screens/campaigns.js';
import * as fmt from './format.js';

window.Alpine = Alpine;

Alpine.store('dash', dashStore());
Alpine.magic('fmt', () => fmt);
Alpine.data('overviewScreen', overviewScreen);
Alpine.data('fanpageScreen', fanpageScreen);
Alpine.data('contentScreen', contentScreen);
Alpine.data('videoScreen', videoScreen);
Alpine.data('adsScreen', adsScreen);
Alpine.data('inboxScreen', inboxScreen);
Alpine.data('teamScreen', teamScreen);
Alpine.data('campaignsScreen', campaignsScreen);

Alpine.start();
