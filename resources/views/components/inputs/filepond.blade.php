<div wire:ignore x-data x-init="
    FilePond.registerPlugin(FilePondPluginImagePreview);
    const pond = FilePond.create($refs.input, {
        allowMultiple: {{ isset($attributes['multiple']) ? 'true' : 'false' }},
        acceptedFileTypes: ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp', 'image/tiff', 'video/mp4', 'video/avi', 'video/quicktime', 'video/x-ms-wmv', 'video/x-flv', 'video/webm', 'video/x-matroska'],
        maxFileSize: '2000MB',
        chunkUploads: true,
        chunkSize: 5000000,
        server: {
            process: (fieldName, file, metadata, load, error, progress, abort, transfer, options) => {
                @this.upload('{{ $attributes['wire:model'] }}', file, load, error, progress)
            },
            revert: (uniqueFileId, load, error) => {
                @this.removeUpload('{{ $attributes['wire:model'] }}', uniqueFileId, load)
            }
        },
        onprocessfile: (error, file) => {
            if (error) {
                console.error('FilePond upload error:', error);
            } else {
                console.log('File uploaded successfully:', file);
                @this.call('$refresh');
            }
        }
    });
">
    <input type="file" x-ref="input" />
</div> 