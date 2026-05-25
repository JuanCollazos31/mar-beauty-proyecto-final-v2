import { bootstrapApplication } from '@angular/platform-browser';
import { appConfig } from './app/app.config';
import { AppComponent } from './app/app';

export default {
    provide: 'app',
    useFactory: (context: any) => {
    return bootstrapApplication(AppComponent, appConfig);
    }
};