<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div id="map" style="height: 400px; width: 100%;"></div>
    <input id="address" type="hidden" value="{{ $getState() }}" {{ $applyStateBindingModifiers('wire:model') }}="{{ $getStatePath() }}" />
    <div id="shape-controls">
        <button onclick="addShape('rectangle')">إضافة مثلث</button>
        <br>
        <br>
        <button onclick="addShape('polygon')">إضافة شكل مخصص</button>
        <br>
        <br>
        <button onclick="removeSelectedShape()">إزالة الشكل المحدد</button>
    </div>

    <script>
        let map, shapes = [];
        let selectedShape = null;

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {lat: 24.697781028628906, lng: 46.68467372601424},
                zoom: 8
            });

            const addressInput = document.getElementById('address');
            const savedData = addressInput.value ? JSON.parse(addressInput.value) : [];
            savedData.forEach(areaData => {
                let shape, price = areaData.price || '';
                if (areaData.type === 'rectangle') {
                    shape = new google.maps.Rectangle({
                        bounds: new google.maps.LatLngBounds(
                            new google.maps.LatLng(areaData.bounds.south, areaData.bounds.west),
                            new google.maps.LatLng(areaData.bounds.north, areaData.bounds.east)
                        ),
                        map: map,
                        editable: true,
                        draggable: true
                    });
                } else if (areaData.type === 'polygon') {
                    shape = new google.maps.Polygon({
                        paths: areaData.paths.map(coord => new google.maps.LatLng(coord.lat, coord.lng)),
                        map: map,
                        editable: true,
                        draggable: true
                    });
                }
                shape.price = price;
                shapes.push(shape);
                addShapeListeners(shape);
                addPriceLabel(shape);
            });
        }

        function addShape(type) {
            let shape, price = prompt("ادخل سعر هذه المنطقة : ");
            if (type === 'rectangle') {
                shape = new google.maps.Rectangle({
                    bounds: map.getBounds(),
                    map: map,
                    editable: true,
                    draggable: true
                });
            } else if (type === 'polygon') {
                const bounds = map.getBounds();
                const center = bounds.getCenter();
                const ne = bounds.getNorthEast();
                const sw = bounds.getSouthWest();
                shape = new google.maps.Polygon({
                    paths: [
                        {lat: center.lat(), lng: center.lng()},
                        {lat: ne.lat(), lng: ne.lng()},
                        {lat: sw.lat(), lng: sw.lng()}
                    ],
                    map: map,
                    editable: true,
                    draggable: true
                });
            }
            shape.price = price;
            shapes.push(shape);
            addShapeListeners(shape);
            addPriceLabel(shape);
            updateAddressInput();
        }

        function removeSelectedShape() {
            if (selectedShape) {
                selectedShape.setMap(null);
                shapes = shapes.filter(shape => shape !== selectedShape);
                selectedShape = null;
                updateAddressInput();
            } else {
                alert("No shape selected to remove");
            }
        }

        function addShapeListeners(shape) {
            if (shape instanceof google.maps.Rectangle) {
                google.maps.event.addListener(shape, 'bounds_changed', () => updateAddressInput());
            } else if (shape instanceof google.maps.Polygon) {
                google.maps.event.addListener(shape.getPath(), 'insert_at', () => updateAddressInput());
                google.maps.event.addListener(shape.getPath(), 'set_at', () => updateAddressInput());
                google.maps.event.addListener(shape.getPath(), 'remove_at', () => updateAddressInput());
            }
            google.maps.event.addListener(shape, 'click', () => {
                const newPrice = prompt("قم بتعديل السعر لهذه المنطقة", shape.price);
                if (newPrice !== null) {
                    shape.price = newPrice;
                    updateAddressInput();
                }
                selectedShape = shape;
            });
        }

        function addPriceLabel(shape) {
            const label = new google.maps.InfoWindow({
                content: '',
                pixelOffset: new google.maps.Size(0, -30)
            });

            const updateLabel = () => {
                const priceContent = document.createElement('div');
                priceContent.style.backgroundColor = 'black';
                priceContent.style.color = 'white';
                priceContent.style.padding = '5px';
                priceContent.style.borderRadius = '5px';
                priceContent.innerText = `السعر: ${shape.price}`;

                label.setContent(priceContent);

                if (shape instanceof google.maps.Rectangle) {
                    label.setPosition(shape.getBounds().getCenter());
                } else if (shape instanceof google.maps.Polygon) {
                    label.setPosition(getPolygonCenter(shape));
                }
                label.open(map);
            };

            if (shape instanceof google.maps.Rectangle) {
                google.maps.event.addListener(shape, 'bounds_changed', updateLabel);
            } else if (shape instanceof google.maps.Polygon) {
                google.maps.event.addListener(shape.getPath(), 'set_at', updateLabel);
                google.maps.event.addListener(shape.getPath(), 'insert_at', updateLabel);
                google.maps.event.addListener(shape.getPath(), 'remove_at', updateLabel);
            }

            updateLabel();
        }

        function getPolygonCenter(polygon) {
            const bounds = new google.maps.LatLngBounds();
            polygon.getPath().forEach((latLng) => {
                bounds.extend(latLng);
            });
            return bounds.getCenter();
        }

        function updateAddressInput() {
            const addressInput = document.getElementById('address');
            const data = shapes.map(shape => {
                const shapeData = {};
                if (shape instanceof google.maps.Rectangle) {
                    shapeData.type = 'rectangle';
                    shapeData.bounds = shape.getBounds().toJSON();
                } else if (shape instanceof google.maps.Polygon) {
                    shapeData.type = 'polygon';
                    shapeData.paths = shape.getPath().getArray().map(latLng => ({lat: latLng.lat(), lng: latLng.lng()}));
                }
                shapeData.price = shape.price;
                return shapeData;
            });
            addressInput.value = JSON.stringify(data);
            addressInput.dispatchEvent(new Event('input', { bubbles: true }));
        }

        window.addEventListener('load', initMap);
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDMPSftpm4EKjd9vvPAdYjpD6VWYSJqQ4o&libraries=drawing" async defer></script>
</x-dynamic-component>
