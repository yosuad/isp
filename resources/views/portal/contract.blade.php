<x-portal-layout>
    <x-slot name="header">
        Mi Contrato
    </x-slot>

    @push('styles')
        @vite('resources/css/portal/contract.css')
    @endpush

    <div class="page-body">
        <div class="form-section">

            {{-- ENCABEZADO --}}
            <div class="contract__header">
                <p class="contract__header-label">Información Reservada</p>
                <h2 class="contract__header-title">
                    CONTRATO ÚNICO CONVERGENTE SERVICIOS FIJOS Y MÓVILES<br>EN LA MODALIDAD POSPAGO
                </h2>
                <div class="contract__header-number">
                    <span class="contract__header-number-label">Contrato N°</span>
                    <strong class="contract__header-number-value">{{ $contract->contract_number ?? 'Pendiente' }}</strong>
                </div>
            </div>

            {{-- CUERPO DEL CONTRATO --}}
            <div class="contract__body">

                <p class="contract__intro">Este contrato explica las condiciones para la prestación de los servicios entre usted y <strong>Cable Net Universitat</strong>, por el que pagará mínimo mensualmente el valor señalado en la sección «Valor de los servicios contratados». Este contrato tendrá vigencia de <strong>{{ $contract->duration_months ?? '__' }} meses</strong>, contados a partir de la fecha de suscripción.</p>

                @if($contract && $contract->auto_renew)
                    <p class="contract__auto-renew"><em>Acepto que mi contrato se renueve sucesiva y automáticamente por un plazo igual al inicial.</em></p>
                @endif

                {{-- INFORMACIÓN DEL USUARIO --}}
                <h3 class="form-section__title contract__section-title">INFORMACIÓN DEL USUARIO</h3>
                <table class="data-table">
                    <tbody>
                        <tr><td><strong>Contrato N°</strong></td><td>{{ $contract->contract_number ?? 'Pendiente' }}</td></tr>
                        <tr><td><strong>Nombre / Razón Social</strong></td><td>{{ $user->name }}</td></tr>
                        <tr><td><strong>Identificación</strong></td><td>{{ $user->document_type }} {{ $user->document_number }}</td></tr>
                        <tr><td><strong>Correo electrónico</strong></td><td>{{ $user->email }}</td></tr>
                        <tr><td><strong>Teléfono de contacto</strong></td><td>{{ $user->mobile }}</td></tr>
                        <tr><td><strong>Dirección del servicio</strong></td><td>{{ $userService->address ?? 'N/A' }} — Estrato {{ $userService->stratum ?? 'N/A' }}</td></tr>
                        <tr><td><strong>Servicio contratado</strong></td><td>{{ $userService->service->name ?? 'N/A' }}</td></tr>
                    </tbody>
                </table>

                {{-- VALOR DE LOS SERVICIOS --}}
                <h3 class="form-section__title contract__section-title">VALOR DE LOS SERVICIOS CONTRATADOS</h3>
                <table class="data-table">
                    <tbody>
                        <tr>
                            <td><strong>Valor mensual plan servicios fijos</strong></td>
                            <td><strong>${{ number_format($userService->servicePrice->price ?? 0, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>

                {{-- INCREMENTOS TARIFARIOS --}}
                <h3 class="form-section__title contract__section-title">INCREMENTOS TARIFARIOS</h3>
                <p><strong>Cable Net Universitat</strong> podrá incrementar anualmente el valor de su plan hasta un máximo del porcentaje pactado del precio vigente. El cambio solo regirá en el periodo siguiente al aviso del incremento, que se enviará por el mismo canal de la factura al menos cinco (5) días hábiles antes de que termine el ciclo de facturación en curso.</p>
                <p>Si la nueva tarifa no le conviene, podrá terminar el contrato pagando solo lo adeudado hasta la fecha. Además, cualquier aumento fuera de lo pactado o sin su autorización le permite dar por terminado el contrato sin penalidades, incluso si existe cláusula de permanencia mínima.</p>

                {{-- PRINCIPALES OBLIGACIONES DEL USUARIO --}}
                <h3 class="form-section__title contract__section-title">PRINCIPALES OBLIGACIONES DEL USUARIO</h3>
                <p>1) Pagar oportunamente los servicios prestados, incluyendo los intereses de mora cuando haya incumplimiento; 2) Suministrar información verdadera; 3) Hacer uso adecuado de los equipos y los servicios; 4) No divulgar ni acceder a pornografía infantil; 5) Avisar a las autoridades cualquier evento de robo o hurto de elementos de la red; 6) Usar equipos móviles homologados; 7) Abstenerse de usar equipos hurtados; 8) No cometer o ser partícipe de actividades de fraude; 9) Hacer uso adecuado de su derecho a presentar PQR; 10) Actuar de buena fe; 11) Mantener actualizada la información de contacto.</p>
                <p>El operador podrá terminar el contrato ante incumplimiento de estas obligaciones.</p>

                {{-- CONDICIONES DE INSTALACIÓN --}}
                <h3 class="form-section__title contract__section-title">CONDICIONES DE ACTIVACIÓN O INSTALACIÓN</h3>
                <p>El plazo máximo de instalación es de <strong>15 días hábiles</strong>, contados a partir de la suscripción del presente contrato.</p>
                <p>En caso de que no sea posible la activación o instalación de alguno de los servicios contratados, usted podrá terminar el contrato sin costo alguno ni penalidades, incluso si existe cláusula de permanencia mínima. Adicionalmente, usted tiene derecho a solicitar la devolución del dinero en caso de haber hecho un pago anticipado.</p>

                {{-- CALIDAD Y COMPENSACIÓN --}}
                <h3 class="form-section__title contract__section-title">CALIDAD Y COMPENSACIÓN</h3>
                <p>Cuando se presente indisponibilidad del servicio o este se suspenda a pesar de su pago oportuno, lo compensaremos en su próxima factura. Debemos cumplir con las condiciones de calidad definidas por la CRC. Consúltelas en nuestra página web.</p>

                {{-- CESIÓN --}}
                <h3 class="form-section__title contract__section-title">CESIÓN</h3>
                <p>Si quiere ceder este contrato a otra persona, debe presentar una solicitud por escrito a través de nuestros Medios de Atención, acompañada de la aceptación por escrito de la persona a la que se hará la cesión. Dentro de los 15 días hábiles siguientes, analizaremos su solicitud y le daremos una respuesta. Si se acepta la cesión queda liberado de cualquier responsabilidad con nosotros.</p>

                {{-- MODIFICACIÓN O TERMINACIÓN --}}
                <h3 class="form-section__title contract__section-title">MODIFICACIÓN O TERMINACIÓN</h3>
                <p>Nosotros no podemos modificar el contrato sin su autorización. Esto incluye que no podemos cobrarle servicios que no haya aceptado expresamente. Si esto ocurre tiene derecho a terminar el contrato, incluso estando vigente la cláusula de permanencia mínima, sin la obligación de pagar suma alguna por este concepto.</p>
                <p>Usted puede en cualquier momento solicitar la modificación o terminación de los servicios contratados. Dicha modificación o terminación se hará efectiva en el período de facturación siguiente, para lo cual deberá presentar la respectiva solicitud por lo menos con <strong>3 días hábiles</strong> de anterioridad a la fecha de corte de facturación.</p>

                {{-- SUSPENSIÓN --}}
                <h3 class="form-section__title contract__section-title">SUSPENSIÓN</h3>
                <p>Usted tiene derecho a solicitar la suspensión del servicio por un máximo de <strong>2 meses al año</strong>. Para esto debe presentar la solicitud antes del inicio del ciclo de facturación que desea suspender. Si existe una cláusula de permanencia mínima, su vigencia se prorrogará por el tiempo que dure la suspensión.</p>

                {{-- PAGO Y FACTURACIÓN --}}
                <h3 class="form-section__title contract__section-title">PAGO Y FACTURACIÓN</h3>
                <p>La factura le debe llegar como mínimo <strong>5 días hábiles</strong> antes de la fecha de pago. Si no llega, puede solicitarla a través de nuestros Medios de Atención y debe pagarla oportunamente.</p>
                <p>Si no paga a tiempo, previo aviso, suspenderemos su servicio hasta que pague sus saldos pendientes. Contamos con 3 días hábiles luego de su pago para reconectarle el servicio.</p>
                <p>Si no paga a tiempo, también podemos reportar su deuda a las centrales de riesgo. Para esto tenemos que avisarle por lo menos una vez con <strong>20 días calendario</strong> de anticipación, si su deuda es superior al 15% del salario mínimo legal mensual vigente (SMLMV).</p>
                <p>Si tiene un reclamo sobre su factura, puede presentarlo antes de la fecha de pago y en ese caso no debe pagar las sumas reclamadas hasta que resolvamos su solicitud. Si ya pagó, tiene <strong>6 meses</strong> para presentar la reclamación.</p>

                {{-- COBRO POR RECONEXIÓN --}}
                <h3 class="form-section__title contract__section-title">COBRO POR RECONEXIÓN DEL SERVICIO</h3>
                <p>En caso de suspensión del servicio por mora en el pago, podremos cobrarle un valor por reconexión que corresponderá estrictamente a los costos asociados a la operación de reconexión. En caso de servicios empaquetados procede máximo un cobro de reconexión por cada tipo de conexión empleado en la prestación de los servicios.</p>

                {{-- CÓMO COMUNICARSE CON NOSOTROS --}}
                <h3 class="form-section__title contract__section-title">CÓMO COMUNICARSE CON NOSOTROS (MEDIOS DE ATENCIÓN)</h3>
                <p>Nuestros medios de atención son: oficinas físicas, página web y líneas telefónicas gratuitas. Presente cualquier queja, petición o recurso a través de estos medios y le responderemos en máximo <strong>15 días hábiles</strong>.</p>
                <p>Si no respondemos es porque aceptamos su petición o reclamo (silencio administrativo positivo). Si no está de acuerdo con nuestra respuesta, tiene la opción de insistir en su reclamo ante nosotros y pedir que enviemos su reclamo directamente a la Superintendencia de Industria y Comercio.</p>

                {{-- CLÁUSULA DE PERMANENCIA MÍNIMA --}}
                <h3 class="form-section__title contract__section-title">CLÁUSULA DE PERMANENCIA MÍNIMA</h3>
                <p>La presente cláusula de permanencia mínima, en caso de ser aceptada por usted, solo aplica respecto del plan de servicios fijos, <strong>NO APLICA SOBRE EL PLAN DE SERVICIOS MÓVILES</strong>.</p>
                <p>Se incluye esta cláusula en consideración a que le estamos otorgando un descuento respecto del valor del cargo por conexión, o le diferimos el pago del mismo, con ocasión de la instalación del servicio. En la factura encontrará el valor a pagar si decide terminar el contrato anticipadamente.</p>

                {{-- CAMBIO DE DOMICILIO --}}
                <h3 class="form-section__title contract__section-title">CAMBIO DE DOMICILIO</h3>
                <p>Usted puede cambiar de domicilio y continuar con el servicio siempre que sea técnicamente posible. Si desde el punto de vista técnico no es viable el traslado del servicio, usted puede ceder su contrato a un tercero o terminarlo pagando el valor de la cláusula de permanencia mínima si está vigente.</p>

                {{-- ENTREGA Y DEVOLUCIÓN DE EQUIPOS --}}
                <h3 class="form-section__title contract__section-title">ENTREGA Y DEVOLUCIÓN DE EQUIPOS</h3>
                <p>Al terminar este contrato usted deberá devolver los equipos entregados. En este sentido, deberá atender la cita que se programe para la recolección de los equipos en el lugar de instalación. El hurto, pérdida o daño de equipos deberá reportarse al operador.</p>

                {{-- ANEXO: DISPOSICIONES LEGALES --}}
                <h3 class="form-section__title contract__section-title">ANEXO DE DISPOSICIONES LEGALES</h3>

                <p><strong>1. AUTORIZACIÓN CENTRALES DE RIESGO</strong><br>
                Conforme a las disposiciones de la Ley 1266 de 2008, autorizo al operador para reportar mi información a las centrales de riesgo en caso de mora en el pago de los servicios contratados, según las condiciones descritas en este contrato.</p>

                <p><strong>2. AUTORIZACIÓN PARA EL TRATAMIENTO DE DATOS PERSONALES</strong><br>
                Conforme a las disposiciones de la Ley 1581 de 2012, autorizo el tratamiento de mis datos personales para los fines relacionados con la prestación de los servicios contratados.</p>

                <p><strong>3. PORNOGRAFÍA INFANTIL</strong><br>
                En cumplimiento de la Ley 679 de 2001, los usuarios de redes globales de información no podrán alojar ni distribuir imágenes, textos o archivos relacionados con actividades sexuales con menores de edad. El incumplimiento acarreará las sanciones administrativas y penales contempladas en las normas vigentes.</p>

                <p class="contract__legal-link">
                    Consulte el régimen de protección de los derechos de los usuarios de comunicaciones en
                    <a href="https://www.crcom.gov.co" target="_blank">www.crcom.gov.co</a>
                </p>

            </div>{{-- fin .contract__body --}}

            {{-- FIRMA --}}
            @if($contract && $contract->signed_at)
                <div class="contract__signed">
                    <p class="contract__signed-date">
                        ✅ <strong>Contrato firmado el:</strong>
                        {{ \Carbon\Carbon::parse($contract->signed_at)->format('d/m/Y H:i') }}
                    </p>
                    @if($contract->signature && \Storage::disk('local')->exists($contract->signature))
                        <div class="contract__signed-row">
                            <span class="contract__signed-label">Firma:</span>
                            <div class="contract__signed-image-wrapper">
                                <img class="contract__signed-image"
                                     src="data:image/png;base64,{{ base64_encode(\Storage::disk('local')->get($contract->signature)) }}"
                                     alt="Firma del suscriptor">
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="contract__sign-box">
                    <h3 class="form-section__title">Firma del suscriptor</h3>
                    <p class="contract__sign-hint">
                        Al firmar, declara haber leído y aceptado todas las condiciones del presente contrato.<br>
                        Firme en el recuadro a continuación usando su dedo o mouse.
                    </p>

                    <canvas id="firma-canvas" class="contract__canvas"></canvas>

                    <div class="form-actions contract__sign-actions">
                        <button type="button" id="btn-limpiar" class="btn-action btn-action--delete">Limpiar</button>
                        <button type="button" id="btn-firmar" class="btn-action btn-action--edit">Firmar contrato</button>
                    </div>

                    <form id="form-firma" method="POST" action="{{ route('portal.contract.sign') }}">
                        @csrf
                        <input type="hidden" name="signature" id="input-firma">
                    </form>
                </div>
            @endif

        </div>
    </div> 

</x-portal-layout>