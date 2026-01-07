import { Controller } from '@hotwired/stimulus';
import Sortable from 'sortablejs';

export default class extends Controller {
    static targets = ["mcqSection", "timelineSection", "photoSection", "typeSelect", "collectionHolder"];

    connect() {
        this.showCorrectSection();
        this.initSortable();
    }

    typeChanged() {
        this.showCorrectSection();
    }

    initSortable() {
        this.collectionHolderTargets.forEach(holder => {
            if (holder.id === 'timeline-holder') {
                new Sortable(holder, {
                    animation: 150,
                    handle: '.handle',
                    ghostClass: 'bg-blue-100'
                });
            }
        });
    }

    showCorrectSection() {
        const typeSelect = this.typeSelectTarget;
        const selectedLabel = typeSelect.options[typeSelect.selectedIndex].text.toLowerCase().trim();

        // Cacher toutes les sections
        this.mcqSectionTarget.classList.add('hidden');
        this.timelineSectionTarget.classList.add('hidden');
        this.photoSectionTarget.classList.add('hidden');

        // Afficher la section correspondante
        if (selectedLabel === 'mcq') {
            this.mcqSectionTarget.classList.remove('hidden');
        } else if (selectedLabel === 'timeline') {
            this.timelineSectionTarget.classList.remove('hidden');
        } else if (selectedLabel === 'photo') {
            this.photoSectionTarget.classList.remove('hidden');
        }
    }

    addCollectionElement(event) {
        event.preventDefault();
        
        const holderId = event.currentTarget.dataset.holder;
        const holder = document.getElementById(holderId);
        
        if (!holder) return;

        const prototype = holder.dataset.prototype;
        let index = parseInt(holder.dataset.index) || 0;
        
        const newForm = prototype.replace(/__name__/g, index);
        holder.dataset.index = index + 1;

        const item = document.createElement('div');
        item.classList.add('relative', 'bg-gray-50', 'p-4', 'rounded', 'mb-4', 'border', 'border-gray-200', 'item-container');
        
        // Ajouter le handle si on est dans la timeline
        if (holder.id === 'timeline-holder') {
            item.classList.add('pl-12');
            const handle = document.createElement('div');
            handle.className = 'absolute top-4 left-4 cursor-move handle text-gray-400 hover:text-gray-600';
            handle.innerHTML = '<i class="fi fi-rs-bars-sort text-xl"></i>';
            item.appendChild(handle);
        }

        item.innerHTML += newForm;
        
        const deleteBtn = document.createElement('button');
        deleteBtn.type = 'button';
        deleteBtn.className = 'absolute top-2 right-2 text-red-600 hover:text-red-800 font-semibold';
        deleteBtn.innerHTML = 'Supprimer <i class="fi fi-rs-trash"></i>';
        deleteBtn.setAttribute('data-action', 'click->enigma-form#removeCollectionElement');
        item.appendChild(deleteBtn);
        
        holder.appendChild(item);
    }

    removeCollectionElement(event) {
        event.preventDefault();
        const item = event.currentTarget.closest('.item-container') || event.currentTarget.closest('.mcq-item, .timeline-item, .photo-item');
        if (item) {
            item.remove();
        }
    }
}
