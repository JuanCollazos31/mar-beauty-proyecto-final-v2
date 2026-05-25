import { Component, OnInit } from '@angular/core';
import { ClientesService } from '../services/clientes.service';
@Component({
  selector: 'app-clientes',
  standalone: true,
  templateUrl: './clientes.html'
})
export class Clientes implements OnInit {

  clientes: any[] = [];

  nuevo = {
    nombre: '',
    telefono: '',
    email: ''
  };

  constructor(private service: ClientesService) {}

  ngOnInit() {
    this.cargar();
  }

  cargar() {
    this.service.getClientes().subscribe(res => {
      this.clientes = res as any[];
    });
  }

  crear() {
    this.service.crearCliente(this.nuevo).subscribe(res => {
      this.clientes.push(res);
      this.nuevo = { nombre: '', telefono: '', email: '' };
    });
  }

  eliminar(id: number) {
    this.service.eliminarCliente(id).subscribe(() => {
      this.clientes = this.clientes.filter(c => c.id !== id);
    });
  }
}