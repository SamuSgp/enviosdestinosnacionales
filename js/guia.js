       
       const checkbox1 = document.getElementById('opcion1');
       const checkbox2 = document.getElementById('opcion2');

       checkbox1.addEventListener('change', function () {
           if (checkbox1.checked) {
               checkbox2.checked = false;
           }
       });

       checkbox2.addEventListener('change', function () {
           if (checkbox2.checked) {
               checkbox1.checked = false;
           }
       });


        //REMITENTE

        function realizarBusqueda() {
            // Obtener el valor del documento ingresado
            var searchTerm = $('#searchTerm').val();

            // Verificar que searchTerm no sea nulo o indefinido
            if (searchTerm) {
                // Realizar la solicitud AJAX a buscar.php
                $.ajax({
                    url: 'buscar.php',
                    type: 'POST',
                    data: { documento: searchTerm },
                    dataType: 'json',
                    success: function (data) {
                        // Procesar los resultados y mostrar en la página
                        mostrarResultados(data);
                    },
                    error: function (error) {
                        console.error('Error en la solicitud AJAX:', error);
                    }
                });
            } else {
                console.error('El documento es nulo o indefinido.');
            }
        }


        function mostrarResultados(resultados) {
            // Limpiar resultados anteriores
            $('#resultados').empty();

            // Crear tabla para mostrar los resultados
            var tabla = $('<table>').appendTo('#resultados');

            // Cabecera de la tabla
            tabla.append('<tr><th>Nombre</th><th>Cédula</th><th>Acción</th></tr>');

            // Llenar la tabla con los resultados
            $.each(resultados, function (index, cliente) {
                var fila = $('<tr>').appendTo(tabla);
                fila.append('<td>' + cliente.Completo + '</td>');
                fila.append('<td>' + cliente.Cedula + '</td>');
                fila.append('<td><button type="button" class="btn btn-success" onclick="agregarCliente(' + cliente.ID + ')">+</button></td>');
            });
        }

        function agregarCliente(clienteId) {
            // Lógica para agregar el cliente, por ejemplo, mostrar un mensaje
            $.ajax({
                method: 'GET',
                url: 'yabuscado.php', 
                data: { documento: clienteId },
                    success: function(response) {
                        var data = JSON.parse(response);
                        $('#CedulaRemitente').val(data.cedula);
                        $('#NombreRemitente').val(data.nombre);
                        $('#TelefonoRemitente').val(data.telefono);
                        $('#IdRemitente').val(data.IdDestinatario);                                
                        $('#DireccionRemitente').val(data.direccion);
                        $('#CorreoRemitente').val(data.correo);
                        $('#ValidarRemitente').val("1");
                    }
            });
            $('#miVentanaModal').modal('hide');
            //alert('Cliente agregado con ID: ' + clienteId);
        }

        //DESTINATARIO
        function realizarBusquedaDestino() {
            // Obtener el valor del documento ingresado
            var searchTerm = $('#searchTermDestino').val();

            // Verificar que searchTerm no sea nulo o indefinido
            if (searchTerm) {
                // Realizar la solicitud AJAX a buscar.php
                $.ajax({
                    url: 'buscar.php',
                    type: 'POST',
                    data: { documento: searchTerm },
                    dataType: 'json',
                    success: function (data) {
                        // Procesar los resultados y mostrar en la página
                        mostrarResultadosDestino(data);
                    },
                    error: function (error) {
                        console.error('Error en la solicitud AJAX:', error);
                    }
                });
            } else {
                console.error('El documento es nulo o indefinido.');
            }
        }


        function mostrarResultadosDestino(resultados) {
            // Limpiar resultados anteriores
            $('#resultadosDestino').empty();

            // Crear tabla para mostrar los resultados
            var tabla = $('<table>').appendTo('#resultadosDestino');

            // Cabecera de la tabla
            tabla.append('<tr><th>Nombre</th><th>Cédula</th><th>Acción</th></tr>');

            // Llenar la tabla con los resultados
            $.each(resultados, function (index, cliente) {
                var fila = $('<tr>').appendTo(tabla);
                fila.append('<td>' + cliente.Completo + '</td>');
                fila.append('<td>' + cliente.Cedula + '</td>');
                fila.append('<td><button type="button" class="btn btn-success" onclick="agregarClienteDestino(' + cliente.ID + ')">+</button></td>');
            });
        }

        function agregarClienteDestino(clienteId) {
            // Lógica para agregar el cliente, por ejemplo, mostrar un mensaje
            $.ajax({
                method: 'GET',
                url: 'yabuscado.php', 
                data: { documento: clienteId },
                    success: function(response) {
                        var data = JSON.parse(response);
                        $('#CedulaDestinatario').val(data.cedula);
                        $('#NombreDestinatario').val(data.nombre);
                        $('#TelefonoDestinatario').val(data.telefono);
                        $('#IdDestinatario').val(data.IdDestinatario);                                
                        $('#DireccionDestinatario').val(data.direccion);
                        $('#CorreoDestinatario').val(data.correo);
                        $('#ValidarDestinatario').val("1");
                    }
            });
            $('#miVentanaModalDestino').modal('hide');
            //alert('Cliente agregado con ID: ' + clienteId);
        }
            
            //DETECTAR INPUT ESCRITO O SELECT MODIFICADO
            // Obtener el elemento de input por su ID
            var Escribio1 = document.getElementById('CedulaRemitente');
            var Escribio2 = document.getElementById('NombreRemitente');
            var Escribio3 = document.getElementById('CedulaDestinatario');
            var Escribio4 = document.getElementById('NombreDestinatario');
            var Escribio5 = document.getElementById('Cantidad');
            var Escribio6 = document.getElementById('Embalaje');
            var Escribio7 = document.getElementById('EmpresaMensajera');
            var Escribio8 = document.getElementById('Declarado');
            var Escribio9 = document.getElementById('ReteFuente');
            var Escribio10 = document.getElementById('Descuento');
            var Escribio11 = document.getElementById('Peso1');
            var Escribio12 = document.getElementById('Alto2');
            var Escribio13 = document.getElementById('Ancho2');
            var Escribio14 = document.getElementById('Largo2');
            var Escribio16 = document.getElementById('Recogida');
            var Escribio17 = document.getElementById('Descuento');
            var Escribio18 = document.getElementById('Compras');
            var Escribio19 = document.getElementById('opcion1');
            var Escribio20 = document.getElementById('opcion2');


            // Agregar un event listener para el evento 'input'
            Escribio1.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio2.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio3.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio4.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio5.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio6.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio7.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio8.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio9.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio10.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio11.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio12.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio13.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio14.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio16.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio17.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio18.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio19.addEventListener('input', function() {
                CalcularPrecio();
            });
            Escribio20.addEventListener('input', function() {
                CalcularPrecio();
            });

        //CAMBIAR VALOR DE COBRO 
        var CobrarOtroValor = document.getElementById('CobrarOtroValor');           
        var input1 = document.getElementById('Valor1');
        var input2 = document.getElementById('Valor2');
        var input3 = document.getElementById('Valor9');
        const NuevoValor1 = parseFloat(document.getElementById('Valor7').value);
        const NuevoValor2 = parseFloat(document.getElementById('Valor8').value);
        const Valor1Anterior = parseFloat(input1.value);
        const Valor2Anterior = parseFloat(input2.value);
    
        CobrarOtroValor.addEventListener('change', function() {
            if (CobrarOtroValor.checked) {
                input1.value = NuevoValor1;
                input2.value = NuevoValor2;
                input3.value = 1;
                CalcularPrecio();
            } else {
                input1.value = Valor1Anterior;
                input2.value = Valor2Anterior;
                input3.value = 0;
                CalcularPrecio();
            }
        });
       
        function CalcularPrecio() {  
                //OTRO
                const Peso = document.getElementById("Peso1");
                const Declarado = document.getElementById("Declarado");
                const Alto = document.getElementById("Alto");
                const Ancho = document.getElementById("Ancho");
                const Largo = document.getElementById("Largo");
                const ReteFuente = document.getElementById("ReteFuente");
                const Descuento = document.getElementById("Descuento");       
                const Recogida = document.getElementById("Recogida");
                const Compras = document.getElementById("Compras");
                const Embalaje = document.getElementById("Embalaje");                    

                //TOMAR LOS VALORES BASE DE DATOS           
                const MaximoDeclarado = document.getElementById("Valor3");
                const ManejoFijo = document.getElementById("Valor4");
                const ManejoSePaso = document.getElementById("Valor5");
                const IVA = document.getElementById("Valor6");           
                const Valor3 = parseFloat(MaximoDeclarado.value);
                const Valor4 = parseFloat(ManejoFijo.value);
                const Valor5 = parseFloat(ManejoSePaso.value);
                const Valor6 = parseFloat(IVA.value);            

                //ASIGNAR VALORES DE LOS INPUT
                var PesoKG = Peso.value;                   
                const ValorDeclarado = Declarado.value;
                const AltoV = Alto.value;
                const AnchoV = Ancho.value;
                const LargoV = Largo.value;
                const RetencionFuente = ReteFuente.value;
                const DescuentoA = Descuento.value;
                const RecogidaA = parseFloat(Recogida.value);
                const ComprasA = parseFloat(Compras.value);
                const EmbalajeA = parseFloat(Embalaje.value);
                const MasKilos = document.getElementById("Valor1");
                const PrimerKilo = document.getElementById("Valor2");
                const Valor1 = parseFloat(MasKilos.value);
                const Valor2 = parseFloat(PrimerKilo.value);
                PesoKG = parseFloat(PesoKG);
                //CALCULAR VOLUMEN 
                var Volumen = LargoV;
                var manejoVariable = 0;
                //CALCULAR QUE ES MAYOR SI EL PESO O EL VOLUMEN
                if (PesoKG > Volumen) {
                    //VALIDAR CUANTO COBRAR POR KILO
                    if (Valor3 >= ValorDeclarado) {
                        const PesoMenos1Kilo = PesoKG - 1;
                        var ValorSinRedondear = (PesoMenos1Kilo * Valor1) + Valor2;                            
                        //REDONDEAR NUMERO A 0 O 1000
                        const UltimoDigito = ValorSinRedondear % 1000;
                        //VALORES A COBRAR
                        var SubTotal = 0;
                        var Valor = 0;
                        var Total = 0;
                        if (UltimoDigito >= 500) {
                            Valor += 1000 - UltimoDigito + ValorSinRedondear;
                        } else {                                
                            Valor = ValorSinRedondear - UltimoDigito ;                                
                        }
                        //CALCULAR SERVICIOS 
                        const Servicios = RecogidaA + ComprasA + EmbalajeA;
                        //CALCULAR DESCUENTOS
                        const Descuentos = (Valor / 100) * DescuentoA;

                        //SUMAR SERVICIOS    
                        SubTotal = Valor4 + Servicios + Valor - Descuentos;   

                        //APLICAR RETE FUENTE 
                        const DescontarRF = (SubTotal / 100) * RetencionFuente; 
                        //APLICAR IVA 
                        const IvaPagar = (SubTotal / 100) * Valor6; 
                        
                        Total = SubTotal - DescontarRF + IvaPagar;
                        //MOSTRAR RESULTADOS
                        const Manejo = document.getElementById("Manejo");
                        const Servicio = document.getElementById("Servicios");
                        const CosteE = document.getElementById("CosteE");
                        const Descuento = document.getElementById("DescuentoVer");
                        const Precio = document.getElementById("precio");
                        const Fuente = document.getElementById("Fuente");
                        const Iva = document.getElementById("Iva");
                        const TotalPagar = document.getElementById("Total");
                        
                        // Cambia el texto del elemento
                        Manejo.textContent = Valor4.toLocaleString();
                        Servicio.textContent = Servicios.toLocaleString();
                        CosteE.textContent = Valor.toLocaleString();
                        Descuento.textContent = Descuentos.toLocaleString();
                        Precio.textContent = SubTotal.toLocaleString();
                        Fuente.textContent = DescontarRF.toLocaleString();
                        Iva.textContent = IvaPagar.toLocaleString();
                        TotalPagar.textContent = Total.toLocaleString();
                        Manejo.textContent = Valor4.toLocaleString();
                        Servicio.textContent = Servicios.toLocaleString();
                        CosteE.textContent = Valor.toLocaleString();
                        Descuento.textContent = Descuentos.toLocaleString();
                        Precio.textContent = SubTotal.toLocaleString();
                        Fuente.textContent = DescontarRF.toLocaleString();
                        Iva.textContent = IvaPagar.toLocaleString();
                        TotalPagar.textContent = Total.toLocaleString();
                        $('#ManejoE').val(Valor4.toLocaleString());
                        $('#ServiciosE').val(Servicios.toLocaleString());
                        $('#CosteEnvioE').val(Valor.toLocaleString());
                        $('#DescuentoE').val(Descuentos.toLocaleString());
                        $('#SubTotalE').val(SubTotal.toLocaleString());
                        $('#RTFuenteE').val(DescontarRF.toLocaleString());
                        $('#IvaE').val(IvaPagar.toLocaleString());
                        $('#TotalE').val(Total.toLocaleString());
                    // [==================================================================]
                    //                      SI SUPERA EL VALOR DECLARADO.
                    // [==================================================================]
                    }else{
                        
                        const PesoMenos1Kilo = PesoKG - 1;
                        //const ValorDeclaradoCobrar = (ValorDeclarado / 100)*4;
                        const ValorDeclaradoCobrar = (ValorDeclarado*Valor5)/100;
                        var ValorSinRedondear = (PesoMenos1Kilo * Valor1) + Valor2;       
                        //REDONDEAR NUMERO A 0 O 1000
                        const UltimoDigito = ValorSinRedondear % 1000;
                        //VALORES A COBRAR
                        var SubTotal = 0;
                        var Valor = 0;
                        var Total = 0;
                        if (UltimoDigito >= 500) {
                            Valor += 1000 - UltimoDigito + ValorSinRedondear;
                        } else {

                            Valor = ValorSinRedondear - UltimoDigito ;
                        }
                        //CALCULAR SERVICIOS 
                        const Servicios = RecogidaA + ComprasA + EmbalajeA;
                        //CALCULAR DESCUENTOS
                        const Descuentos = (Valor / 100) * DescuentoA;

                        //SUMAR SERVICIOS    
                        SubTotal = ValorDeclaradoCobrar + Servicios + Valor - Descuentos;   
                        //APLICAR RETE FUENTE 
                        const DescontarRF = (SubTotal / 100) * RetencionFuente; 
                        //APLICAR IVA 
                        const IvaPagar = (SubTotal / 100) * Valor6; 
                        
                        Total = SubTotal - DescontarRF + IvaPagar;
                        //MOSTRAR RESULTADOS
                        const Manejo = document.getElementById("Manejo");
                        const Servicio = document.getElementById("Servicios");
                        const CosteE = document.getElementById("CosteE");
                        const Descuento = document.getElementById("DescuentoVer");
                        const Precio = document.getElementById("precio");
                        const Fuente = document.getElementById("Fuente");
                        const Iva = document.getElementById("Iva");
                        const TotalPagar = document.getElementById("Total");
                        
                        // Cambia el texto del elemento
                        Manejo.textContent = ValorDeclaradoCobrar.toLocaleString();
                        Servicio.textContent = Servicios.toLocaleString();
                        CosteE.textContent = Valor.toLocaleString();
                        Descuento.textContent = Descuentos.toLocaleString();
                        Precio.textContent = SubTotal.toLocaleString();
                        Fuente.textContent = DescontarRF.toLocaleString();
                        Iva.textContent = IvaPagar.toLocaleString();
                        TotalPagar.textContent = Total.toLocaleString();
                        $('#ManejoE').val(Valor4.toLocaleString());
                        $('#ServiciosE').val(Servicios.toLocaleString());
                        $('#CosteEnvioE').val(Valor.toLocaleString());
                        $('#DescuentoE').val(Descuentos.toLocaleString());
                        $('#SubTotalE').val(SubTotal.toLocaleString());
                        $('#RTFuenteE').val(DescontarRF.toLocaleString());
                        $('#IvaE').val(IvaPagar.toLocaleString());
                        $('#TotalE').val(Total.toLocaleString());
                    }
                }else{
                    // [==================================================================]
                    //                 SI EL VOLUMEN ES MAYOR A LOS KILOS.
                    // [==================================================================]
                    //VALIDAR CUANTO COBRAR POR KILO
                    if (Valor3 >= ValorDeclarado) {
                        const PesoMenos1Volumen = Volumen - 1;
                        var ValorSinRedondear = (PesoMenos1Volumen * Valor1) + Valor2;                 
                        //REDONDEAR NUMERO A 0 O 1000
                        const UltimoDigito = ValorSinRedondear % 1000;
                        //VALORES A COBRAR
                        var SubTotal = 0;
                        var Valor = 0;
                        var Total = 0;
                        if (UltimoDigito >= 500) {
                            Valor += 1000 - UltimoDigito + ValorSinRedondear;
                        } else {

                            Valor = ValorSinRedondear - UltimoDigito ;
                        }
                        //CALCULAR SERVICIOS 
                        const Servicios = RecogidaA + ComprasA + EmbalajeA;
                        //CALCULAR DESCUENTOS
                        const Descuentos = (Valor / 100) * DescuentoA;

                        //SUMAR SERVICIOS    
                        SubTotal = Valor4 + Servicios + Valor - Descuentos;   

                        //APLICAR RETE FUENTE 
                        const DescontarRF = (SubTotal / 100) * RetencionFuente; 
                        //APLICAR IVA 
                        const IvaPagar = (SubTotal / 100) * Valor6; 
                        
                        Total = SubTotal - DescontarRF + IvaPagar;
                        //MOSTRAR RESULTADOS
                        const Manejo = document.getElementById("Manejo");
                        const Servicio = document.getElementById("Servicios");
                        const CosteE = document.getElementById("CosteE");
                        const Descuento = document.getElementById("DescuentoVer");
                        const Precio = document.getElementById("precio");
                        const Fuente = document.getElementById("Fuente");
                        const Iva = document.getElementById("Iva");
                        const TotalPagar = document.getElementById("Total");
                        
                        // Cambia el texto del elemento
                        Manejo.textContent = Valor4.toLocaleString();
                        Servicio.textContent = Servicios.toLocaleString();
                        CosteE.textContent = Valor.toLocaleString();
                        Descuento.textContent = Descuentos.toLocaleString();
                        Precio.textContent = SubTotal.toLocaleString();
                        Fuente.textContent = DescontarRF.toLocaleString();
                        Iva.textContent = IvaPagar.toLocaleString();
                        TotalPagar.textContent = Total.toLocaleString();
                        $('#ManejoE').val(Valor4.toLocaleString());
                        $('#ServiciosE').val(Servicios.toLocaleString());
                        $('#CosteEnvioE').val(Valor.toLocaleString());
                        $('#DescuentoE').val(Descuentos.toLocaleString());
                        $('#SubTotalE').val(SubTotal.toLocaleString());
                        $('#RTFuenteE').val(DescontarRF.toLocaleString());
                        $('#IvaE').val(IvaPagar.toLocaleString());
                        $('#TotalE').val(Total.toLocaleString());
                    // [==================================================================]
                    //                      SI SUPERA EL VALOR DECLARADO.
                    // [==================================================================]
                    }else{
                        const PesoMenos1Volumen = Volumen - 1;
                        //const ValorDeclaradoCobrar = (ValorDeclarado / 100) * 4;
                        const ValorDeclaradoCobrar = (ValorDeclarado*Valor5)/100;
                        var ValorSinRedondear = (PesoMenos1Volumen * Valor1) + Valor2;       
                        //REDONDEAR NUMERO A 0 O 1000
                        const UltimoDigito = ValorSinRedondear % 1000;
                        //VALORES A COBRAR
                        var SubTotal = 0;
                        var Valor = 0;
                        var Total = 0;
                        if (UltimoDigito >= 500) {
                            Valor += 1000 - UltimoDigito + ValorSinRedondear;
                        } else {

                            Valor = ValorSinRedondear - UltimoDigito ;
                        }

                        //CALCULAR SERVICIOS 
                        const Servicios = RecogidaA + ComprasA + EmbalajeA;
                        //CALCULAR DESCUENTOS
                        const Descuentos = (Valor / 100) * DescuentoA;

                        //SUMAR SERVICIOS    
                        SubTotal = ValorDeclaradoCobrar + Servicios + Valor - Descuentos;   
                        //APLICAR RETE FUENTE 
                        const DescontarRF = (SubTotal / 100) * RetencionFuente; 
                        //APLICAR IVA 
                        const IvaPagar = (SubTotal / 100) * Valor6; 
                        
                        Total = SubTotal - DescontarRF + IvaPagar;
                        //MOSTRAR RESULTADOS
                        const Manejo = document.getElementById("Manejo");                            
                        const Servicio = document.getElementById("Servicios");
                        const CosteE = document.getElementById("CosteE");
                        const Descuento = document.getElementById("DescuentoVer");
                        const Precio = document.getElementById("precio");
                        const Fuente = document.getElementById("Fuente");
                        const Iva = document.getElementById("Iva");
                        const TotalPagar = document.getElementById("Total");
                        
                        // Cambia el texto del elemento
                        Manejo.textContent = ValorDeclaradoCobrar.toLocaleString();
                        Servicio.textContent = Servicios.toLocaleString();
                        CosteE.textContent = Valor.toLocaleString();
                        Descuento.textContent = Descuentos.toLocaleString();
                        Precio.textContent = SubTotal.toLocaleString();
                        Fuente.textContent = DescontarRF.toLocaleString();
                        Iva.textContent = IvaPagar.toLocaleString();
                        TotalPagar.textContent = Total.toLocaleString();
                        $('#ManejoE').val(ValorDeclaradoCobrar.toLocaleString());
                        $('#ServiciosE').val(Servicios.toLocaleString());
                        $('#CosteEnvioE').val(Valor.toLocaleString());
                        $('#DescuentoE').val(Descuentos.toLocaleString());
                        $('#SubTotalE').val(SubTotal.toLocaleString());
                        $('#RTFuenteE').val(DescontarRF.toLocaleString());
                        $('#IvaE').val(IvaPagar.toLocaleString());
                        $('#TotalE').val(Total.toLocaleString());
                    }
                }                    
        }