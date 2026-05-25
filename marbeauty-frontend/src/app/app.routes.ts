import { Routes } from '@angular/router';

import { Dashboard } from './pages/dashboard/dashboard';
import { Clientes } from './pages/clientes/clientes';
import { Citas } from './pages/citas/citas';
import { Pagos } from './pages/pagos/pagos';
import { Servicios } from './pages/servicios/servicios';

export const routes: Routes = [
  { path: 'dashboard', component: Dashboard },
  { path: 'clientes', component: Clientes },
  { path: 'citas', component: Citas },
  { path: 'pagos', component: Pagos },
  { path: 'servicios', component: Servicios },
  { path: '', redirectTo: 'dashboard', pathMatch: 'full' }
];