import { Controller } from '@hotwired/stimulus';
import Sortable from 'sortablejs';

export default class extends Controller {
    static values = {
        saveUrl: String
    }

    static targets = ["list", "item"]

    connect() {
        this.sortable = new Sortable(this.listTarget, {
            animation: 150,
            handle: '.handle',
            onEnd: () => this.save()
        });
    }

    save() {
        // Récupérer les items dans l'ordre actuel du DOM
        const items = this.listTarget.querySelectorAll('[data-selection-target="item"]');
        
        const data = {
            enigmas: Array.from(items).map((item, index) => {
                const checkbox = item.querySelector('input[type="checkbox"]');
                return {
                    id: parseInt(item.dataset.id),
                    order: index + 1,
                    isActive: checkbox ? checkbox.checked : false
                };
            })
        };

        fetch(this.saveUrlValue, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur serveur');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                console.log('Sauvegardé avec succès');
            }
        })
        .catch(error => {
            console.error('Erreur lors de la sauvegarde:', error);
        });
    }

    toggle(event) {
        // Petit délai pour s'assurer que le checkbox est bien mis à jour
        setTimeout(() => this.save(), 10);
    }
}
