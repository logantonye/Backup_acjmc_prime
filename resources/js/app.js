import "./bootstrap";
import { initTiptapEditor, setupTiptapToolbar } from "./tiptap-editor";
import {
    Chart,
    BarController,
    BarElement,
    CategoryScale,
    LinearScale,
    Title,
    Tooltip,
    Legend,
} from "chart.js";

// Register Chart.js components
Chart.register(
    BarController,
    BarElement,
    CategoryScale,
    LinearScale,
    Title,
    Tooltip,
    Legend
);

// Make Chart available globally
window.Chart = Chart;

// Make Tiptap editor functions available globally
window.initTiptapEditor = initTiptapEditor;
window.setupTiptapToolbar = setupTiptapToolbar;

document.addEventListener("alpine:init", () => {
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

    Alpine.data("convictForm", (statesData) => ({
        convictStep: 1,
        statesData: statesData,
        selectedSuretyState: "",
        suretyLgas: [],
        states() {
            return this.statesData.map((state) => state.state);
        },
        updateSuretyLgas() {
            this.suretyLgas =
                this.statesData.find(
                    (s) => s.state === this.selectedSuretyState
                )?.lgas || [];
            this.$wire.set("surety_state", this.selectedSuretyState);
            this.$wire.set("surety_lga", "");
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
            // Ensure all files have the expected structure
            this.files = existing
                .filter((file) => file != null)
                .map((file) => ({
                    url: file.url || file.path || "",
                    path: file.path || file.url || "",
                    name: file.name || file.original_name || "Unnamed file",
                    size: file.size || 0,
                    mime_type: file.mime_type || "application/octet-stream",
                    ...file,
                }));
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
                    formData.append("file", file);
                    formData.append(
                        "_token",
                        document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content")
                    );

                    // Upload file
                    const response = await fetch(uploadRoute, {
                        method: "POST",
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
                            mime_type: result.mime_type,
                        });
                    } else {
                        console.error("Upload failed:", result.error);
                        alert("Upload failed: " + result.error);
                    }
                } catch (error) {
                    console.error("Upload error:", error);
                    alert("Upload failed: " + error.message);
                }

                // Update progress
                this.uploadProgress = Math.round(
                    ((i + 1) / newFiles.length) * 100
                );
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
                    method: "DELETE",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                    },
                    body: JSON.stringify({
                        path: file.path,
                    }),
                });
            } catch (error) {
                console.error("Delete error:", error);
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
                        method: "DELETE",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute("content"),
                        },
                        body: JSON.stringify({
                            path: file.path,
                        }),
                    });
                } catch (error) {
                    console.error("Delete error:", error);
                }
            }

            // Clear arrays
            this.files = [];

            // Update Livewire model
            this.$wire.set(wireModel, this.files);
            this.$refs.fileInput.value = null;
        },
    }));

    Alpine.data("fileMultiInput", (wireModel, uploadRoute, deleteRoute) => ({
        files: [],
        uploading: false,
        uploadProgress: 0,

        init() {
            // Initialize with existing files from Livewire
            const existing = this.$wire.get(wireModel) || [];
            // Ensure all files have the expected structure
            this.files = existing
                .filter((file) => file != null)
                .map((file) => ({
                    url: file.url || file.path || "",
                    path: file.path || file.url || "",
                    name: file.name || file.original_name || "Unnamed file",
                    size: file.size || 0,
                    type:
                        file.mime_type ||
                        file.type ||
                        "application/octet-stream",
                    mime_type:
                        file.mime_type ||
                        file.type ||
                        "application/octet-stream",
                    ...file,
                }));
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
                    formData.append("file", file);
                    formData.append(
                        "_token",
                        document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content")
                    );

                    // Upload file
                    const response = await fetch(uploadRoute, {
                        method: "POST",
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
                            type: result.mime_type,
                            mime_type: result.mime_type,
                        });
                    } else {
                        console.error("Upload failed:", result.error);
                        alert("Upload failed: " + result.error);
                    }
                } catch (error) {
                    console.error("Upload error:", error);
                    alert("Upload failed: " + error.message);
                }

                // Update progress
                this.uploadProgress = Math.round(
                    ((i + 1) / newFiles.length) * 100
                );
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
                    method: "DELETE",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                    },
                    body: JSON.stringify({
                        path: file.path,
                    }),
                });
            } catch (error) {
                console.error("Delete error:", error);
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
                        method: "DELETE",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute("content"),
                        },
                        body: JSON.stringify({
                            path: file.path,
                        }),
                    });
                } catch (error) {
                    console.error("Delete error:", error);
                }
            }

            // Clear arrays
            this.files = [];

            // Update Livewire model
            this.$wire.set(wireModel, this.files);
            this.$refs.fileInput.value = null;
        },
    }));

    Alpine.data("imageSingleInput", (wireModel, uploadUrl, deleteUrl) => ({
        file: null,
        uploading: false,
        uploadProgress: 0,

        init() {
            // Initialize with existing Livewire value if any
            const existingValue = this.$wire.get(wireModel);
            if (existingValue) {
                this.file =
                    typeof existingValue === "string"
                        ? { url: existingValue, name: "Existing file", size: 0 }
                        : {
                              url:
                                  existingValue.url || existingValue.path || "",
                              name:
                                  existingValue.name ||
                                  existingValue.original_name ||
                                  "Existing file",
                              size: existingValue.size || 0,
                              ...existingValue,
                          };
            }

            // Watch for changes in the Livewire model (e.g., when reset() is called)
            this.$watch(
                () => this.$wire.get(wireModel),
                (newValue) => {
                    if (!newValue || newValue === null || newValue === "") {
                        // Model was reset, clear the file
                        this.file = null;
                    } else if (
                        newValue !== this.file?.url &&
                        newValue !== this.file
                    ) {
                        // Model was set to a new value
                        this.file =
                            typeof newValue === "string"
                                ? {
                                      url: newValue,
                                      name: "Existing file",
                                      size: 0,
                                  }
                                : {
                                      url: newValue.url || newValue.path || "",
                                      name:
                                          newValue.name ||
                                          newValue.original_name ||
                                          "Existing file",
                                      size: newValue.size || 0,
                                      ...newValue,
                                  };
                    }
                }
            );
        },

        async handleFileChange(event) {
            const selectedFile = event.target.files[0];
            if (!selectedFile) return;

            this.uploading = true;
            this.uploadProgress = 0;

            const formData = new FormData();
            formData.append("file", selectedFile);

            // Get CSRF token
            const token = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content");
            if (token) {
                formData.append("_token", token);
            }

            try {
                const response = await fetch(uploadUrl, {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                    },
                });

                if (response.ok) {
                    const result = await response.json();
                    this.file = result;

                    this.$wire.set(wireModel, result);
                } else {
                    console.error("Upload failed:", response.statusText);
                    alert("Upload failed. Please try again.");
                }
            } catch (error) {
                console.error("Upload error:", error);
                alert("Upload failed. Please try again.");
            } finally {
                this.uploading = false;
                this.uploadProgress = 0;
                // Clear the input
                this.$refs.fileInput.value = null;
            }
        },

        async removeFile() {
            if (!this.file || !this.file.path) return;

            // Get CSRF token
            const token = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content");

            try {
                const response = await fetch(deleteUrl, {
                    method: "DELETE",
                    headers: {
                        "Content-Type": "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                        "X-CSRF-TOKEN": token,
                    },
                    body: JSON.stringify({
                        path: this.file.path,
                    }),
                });

                if (response.ok) {
                    this.file = null;
                    this.$wire.set(wireModel, null);
                } else {
                    console.error("Delete failed:", response.statusText);
                }
            } catch (error) {
                console.error("Delete error:", error);
            }
        },
    }));
});
