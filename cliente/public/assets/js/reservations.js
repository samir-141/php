/**
 * Maneja el sistema de reservas y horarios
 */
class Reservations {
  constructor(appUrl) {
    this.appUrl = appUrl;
    this.dateInput = document.getElementById("date");
    this.barberSelect = document.getElementById("barber");
    this.serviceSelect = document.getElementById("service");
    this.timeSlotsGrid = document.getElementById("timeSlotsGrid");
    this.noSlotsMessage = document.getElementById("noSlotsMessage");
    this.selectedTimeInput = document.getElementById("selectedTime");
    this.selectedServicePriceInput = document.getElementById(
      "selectedServicePrice"
    );

    this.init();
  }

  init() {
    if (!this.dateInput) {
      console.warn("Reservations: Date input not found");
      return;
    }

    this.bindEvents();
    console.log("Reservations: Initialized successfully");
  }

  bindEvents() {
   
    this.dateInput.addEventListener("change", () => {
      const barberoId = this.barberSelect ? this.barberSelect.value : "";
      this.loadTimeSlots(this.dateInput.value, barberoId);
    });

   
    if (this.barberSelect) {
      this.barberSelect.addEventListener("change", () => {
        const fecha = this.dateInput.value;
        if (fecha) {
          this.loadTimeSlots(fecha, this.barberSelect.value);
        }
      });
    }

   
    if (this.serviceSelect) {
      this.serviceSelect.addEventListener("change", () => {
        const option =
          this.serviceSelect.options[this.serviceSelect.selectedIndex];
        if (option.value && this.selectedServicePriceInput) {
          this.selectedServicePriceInput.value = option.dataset.precio;
        }
      });
    }
  }

  loadTimeSlots(fecha, barberoId = null) {
    if (!this.timeSlotsGrid) {
      console.error("Reservations: Time slots grid not found");
      return;
    }

    this.showLoading();

    const url = `${this.appUrl}/public/api/horarios.php?fecha=${fecha}${barberoId ? "&barbero_id=" + barberoId : ""}`;

    console.log("Reservations: Loading time slots from URL:", url);
    console.log("Reservations: App URL configured as:", this.appUrl);

    fetch(url)
      .then((response) => {
        console.log("Reservations: Response status:", response.status);
        console.log("Reservations: Response headers:", response.headers);

        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
      })
      .then((data) => {
        console.log("Reservations: API response data:", data);
        this.renderTimeSlots(data);
      })
      .catch((error) => {
        console.error("Reservations: Detailed error:", error);
        console.error("Reservations: Error stack:", error.stack);
        this.showError("Error al cargar horarios: " + error.message);
      });
  }

  showLoading() {
    this.timeSlotsGrid.innerHTML = `
            <div class="col-span-2 text-center text-gray-500 text-sm py-4">
                <i class="fas fa-spinner fa-spin mr-2"></i>
                Cargando horarios...
            </div>
        `;
  }

  showError(message) {
    this.timeSlotsGrid.innerHTML = `
            <div class="col-span-2 text-center text-red-500 text-sm py-4">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                ${message}
            </div>
        `;
  }

  renderTimeSlots(data) {
    this.timeSlotsGrid.innerHTML = "";

    // Verificar el nuevo formato de respuesta
    const horarios = data.data ? data.data.horarios : data.horarios;
    
    if (!data.success || !horarios || !horarios.length) {
      if (this.noSlotsMessage) {
        this.noSlotsMessage.classList.remove("hidden");
      }
      return;
    }

    if (this.noSlotsMessage) {
      this.noSlotsMessage.classList.add("hidden");
    }

    horarios.forEach((slot) => {
      const slotElement = this.createTimeSlotElement(slot);
      this.timeSlotsGrid.appendChild(slotElement);
    });
  }

  createTimeSlotElement(slot) {
    const slotElement = document.createElement("button");
    slotElement.type = "button";
    slotElement.textContent = this.formatTime(slot.hora_inicio);

    if (slot.disponible) {
      slotElement.className =
        "py-2 px-3 rounded-lg text-xs font-medium bg-gray-100 hover:bg-amber-100 border border-gray-200 hover:border-amber-300 transition-all duration-200 available-slot";
      slotElement.addEventListener("click", () => {
        this.selectTimeSlot(slotElement, slot.hora_inicio);
      });
    } else {
      slotElement.className =
        "py-2 px-3 rounded-lg text-xs font-medium bg-gray-200 text-gray-400 border border-gray-200 cursor-not-allowed booked-slot";
      slotElement.disabled = true;
    }

    return slotElement;
  }

  selectTimeSlot(element, horaInicio) {
  
    document.querySelectorAll(".available-slot").forEach((el) => {
      el.classList.remove(
        "selected-slot",
        "bg-amber-500",
        "text-white",
        "border-amber-500"
      );
      el.classList.add("bg-gray-100", "hover:bg-amber-100", "border-gray-200");
    });

    element.classList.remove(
      "bg-gray-100",
      "hover:bg-amber-100",
      "border-gray-200"
    );
    element.classList.add(
      "selected-slot",
      "bg-amber-500",
      "text-white",
      "border-amber-500"
    );

  
    if (this.selectedTimeInput) {
      this.selectedTimeInput.value = horaInicio;
    }

    console.log("Reservations: Time slot selected:", horaInicio);
  }

  formatTime(timeStr) {
    const [h, m] = timeStr.split(":");
    let hour = parseInt(h);
    const ampm = hour >= 12 ? "PM" : "AM";
    hour = hour % 12 || 12;
    return `${hour}:${m} ${ampm}`;
  }

  
  selectService(servicioId) {
    if (!this.serviceSelect) {
      console.warn("Reservations: Service select not found");
      return;
    }

    this.serviceSelect.value = servicioId;
    this.serviceSelect.dispatchEvent(new Event("change"));

   
    const reservasSection = document.getElementById("reservas");
    if (reservasSection) {
      reservasSection.scrollIntoView({ behavior: "smooth" });
    }
  }

 
  selectPromotion(promoId) {
    const url = `${this.appUrl}/public/api/get_promocion.php?id=${promoId}`;

    fetch(url)
      .then((response) => {
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
      })
      .then((promo) => {
        this.showPromotionModal(promo);
      })
      .catch((error) => {
        console.error("Reservations: Error loading promotion:", error);
        this.showPromotionError();
      });
  }

  showPromotionModal(promo) {
    if (typeof Swal !== "undefined") {
      // Swal.fire({
      //   title: `Reservar ${promo.titulo}`,
      //   html: `
      //               <p>Estás reservando la promoción <strong>${promo.titulo}</strong></p>
      //               <p>Precio con descuento: S/${promo.precio}</p>
      //               <p>Descuento: ${promo.descuento_porcentaje}%</p>
      //           `,
      //   icon: "info",
      //   showCancelButton: true,
      //   confirmButtonColor: "#d97706",
      //   cancelButtonColor: "#6b7280",
      //   confirmButtonText: "Continuar con la reserva",
      //   cancelButtonText: "Cancelar",
      // }).then((result) => {
      //   if (result.isConfirmed) {
      //     const reservasSection = document.getElementById("reservas");
      //     if (reservasSection) {
      //       reservasSection.scrollIntoView({ behavior: "smooth" });
      //     }
      //   }
      // });
    } else {
      
      if (
        confirm(
          `¿Deseas reservar la promoción "${promo.titulo}" por S/${promo.precio}?`
        )
      ) {
        const reservasSection = document.getElementById("reservas");
        if (reservasSection) {
          reservasSection.scrollIntoView({ behavior: "smooth" });
        }
      }
    }
  }

  showPromotionError() {
    if (typeof Swal !== "undefined") {
      // Swal.fire({
      //   title: "Error",
      //   text: "No se pudo cargar la información de la promoción",
      //   icon: "error",
      //   confirmButtonColor: "#d97706",
      // });
    } else {
      alert("Error: No se pudo cargar la información de la promoción");
    }
  }
}

// Export for module usage
if (typeof module !== "undefined" && module.exports) {
  module.exports = Reservations;
}
