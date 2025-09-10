import "./bootstrap";

document.addEventListener("alpine:init", () => {
    Alpine.data("notification", () => ({
        notifications: [],
        displayDuration: 3000,

        addNotification({
            variant = "info",
            sender = null,
            title = null,
            message = null,
        }) {
            const id = Date.now();
            const notification = { id, variant, sender, title, message };

            // Keep only the most recent 20 notifications
            if (this.notifications.length >= 20) {
                this.notifications.splice(0, this.notifications.length - 19);
            }
            // Add the new notification to the notifications stack
            this.notifications.push(notification);
        },
        removeNotification(id) {
            setTimeout(() => {
                this.notifications = this.notifications.filter(
                    (notification) => notification.id !== id
                );
            }, 400);
        },
    }));

    Alpine.data("partyForm", (statesData) => ({
        levelStep: 1,
        statesData: statesData,
        selectedState: "",
        lgas: [],
        states() {
            return this.statesData.map((state) => state.state);
        },
        updateLgas() {
            this.lgas =
                this.statesData.find((s) => s.state === this.selectedState)
                    ?.lgas || [];
            this.$wire.set("state", this.selectedState);
            this.$wire.set("lga", "");
        },
    }));

    Alpine.data("suspectForm", (statesData) => ({
        levelStep: 1,
        statesData: statesData,
        selectedState: "",
        selectedSuretyState: "",
        lgas: [],
        suretyLgas: [],
        detentionDate: "",
        releaseDate: "",
        detentionDuration: "",

        init() {
            // Watch for changes in detention dates and calculate duration
            this.$watch("detentionDate", () =>
                this.calculateDetentionDuration()
            );
            this.$watch("releaseDate", () => this.calculateDetentionDuration());
        },

        states() {
            return this.statesData.map((state) => state.state);
        },

        updateLgas() {
            this.lgas =
                this.statesData.find((s) => s.state === this.selectedState)
                    ?.lgas || [];
            this.$wire.set("state", this.selectedState);
            this.$wire.set("lga", "");
        },

        updateSuretyLgas() {
            this.suretyLgas =
                this.statesData.find(
                    (s) => s.state === this.selectedSuretyState
                )?.lgas || [];
            this.$wire.set("surety_state", this.selectedSuretyState);
            this.$wire.set("surety_lga", "");
        },

        calculateDetentionDuration() {
            if (this.detentionDate && this.releaseDate) {
                const startDate = new Date(this.detentionDate);
                const endDate = new Date(this.releaseDate);

                if (endDate >= startDate) {
                    const timeDiff = endDate.getTime() - startDate.getTime();
                    const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));

                    if (daysDiff === 0) {
                        this.detentionDuration = "Same day";
                    } else if (daysDiff === 1) {
                        this.detentionDuration = "1 day";
                    } else if (daysDiff < 30) {
                        this.detentionDuration = daysDiff + " days";
                    } else if (daysDiff < 365) {
                        const months = Math.floor(daysDiff / 30);
                        const remainingDays = daysDiff % 30;
                        if (remainingDays === 0) {
                            this.detentionDuration =
                                months === 1 ? "1 month" : months + " months";
                        } else {
                            this.detentionDuration =
                                (months === 1
                                    ? "1 month"
                                    : months + " months") +
                                " and " +
                                (remainingDays === 1
                                    ? "1 day"
                                    : remainingDays + " days");
                        }
                    } else {
                        const years = Math.floor(daysDiff / 365);
                        const remainingDays = daysDiff % 365;
                        const months = Math.floor(remainingDays / 30);
                        const days = remainingDays % 30;

                        let result = years === 1 ? "1 year" : years + " years";
                        if (months > 0) {
                            result +=
                                ", " +
                                (months === 1 ? "1 month" : months + " months");
                        }
                        if (days > 0) {
                            result +=
                                ", " + (days === 1 ? "1 day" : days + " days");
                        }
                        this.detentionDuration = result;
                    }
                } else {
                    this.detentionDuration = "";
                }
            } else {
                this.detentionDuration = "";
            }

            // Sync with Livewire
            this.$wire.set("duration_of_detention", this.detentionDuration);
        },
    }));

    Alpine.data("imageMultiInput", (wireModel, uploadRoute, deleteRoute) => ({
        files: [],
        uploading: false,
        uploadProgress: 0,

        init() {
            // Initialize with existing files from Livewire
            const existing = this.$wire.get(wireModel) || [];
            this.files = [...existing];
        },

        async handleFileChange(e) {
            const newFiles = Array.from(e.target.files);
            this.uploading = true;
            this.uploadProgress = 0;

            for (let i = 0; i < newFiles.length; i++) {
                const file = newFiles[i];
                
                try {
                    // Create FormData for upload
                    const formData = new FormData();
                    formData.append('file', file);
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                    // Upload file
                    const response = await fetch(uploadRoute, {
                        method: 'POST',
                        body: formData,
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Add uploaded file to our collection
                        this.files.push({
                            url: result.url,
                            path: result.path,
                            name: result.original_name,
                            size: result.size,
                            mime_type: result.mime_type
                        });
                    } else {
                        console.error('Upload failed:', result.error);
                        alert('Upload failed: ' + result.error);
                    }
                } catch (error) {
                    console.error('Upload error:', error);
                    alert('Upload failed: ' + error.message);
                }

                // Update progress
                this.uploadProgress = Math.round(((i + 1) / newFiles.length) * 100);
            }

            // Update Livewire model with file URLs/paths
            this.$wire.set(wireModel, this.files);
            
            // Clear input and reset state
            e.target.value = null;
            this.uploading = false;
            this.uploadProgress = 0;
        },

        async removeFile(index) {
            const file = this.files[index];
            
            try {
                // Delete file from server
                await fetch(deleteRoute, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        path: file.path
                    })
                });
            } catch (error) {
                console.error('Delete error:', error);
            }

            // Remove from array
            this.files.splice(index, 1);
            
            // Update Livewire model
            this.$wire.set(wireModel, this.files);
            
            if (this.files.length === 0) {
                this.$refs.fileInput.value = null;
            }
        },

        async clearAllFiles() {
            // Delete all files from server
            for (const file of this.files) {
                try {
                    await fetch(deleteRoute, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            path: file.path
                        })
                    });
                } catch (error) {
                    console.error('Delete error:', error);
                }
            }

            // Clear arrays
            this.files = [];
            
            // Update Livewire model
            this.$wire.set(wireModel, this.files);
            this.$refs.fileInput.value = null;
        }
    }));
});
