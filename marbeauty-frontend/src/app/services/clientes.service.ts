import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';

@Injectable({ providedIn: 'root' })
export class ClientesService {

  private api = 'http://127.0.0.1:8000/api/clientes';

  constructor(private http: HttpClient) {}

  getClientes() {
    return this.http.get(this.api);
  }

  crearCliente(data: any) {
    return this.http.post(this.api, data);
  }

  eliminarCliente(id: number) {
    return this.http.delete(`${this.api}/${id}`);
  }
}