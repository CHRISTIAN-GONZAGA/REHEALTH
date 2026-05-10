import json
import threading
import time


class SimulationEngine:
    def __init__(self):
        self.running = False
        self.speed = 1.0
        self.vehicles = []
        self._thread = None

    def setup(self, routes, count=7):
        self.vehicles = []
        for i in range(count):
            route = routes[i % len(routes)]
            stops = json.loads(route["stops_json"])
            self.vehicles.append(
                {
                    "id": f"V{i+1}",
                    "route": route["code"],
                    "vehicle_type": route["vehicle_type"],
                    "progress": 0.0,
                    "stops": stops,
                    "current_stop": stops[0],
                }
            )

    def start(self, on_tick):
        if self.running:
            return
        self.running = True

        def loop():
            while self.running:
                for v in self.vehicles:
                    v["progress"] = (v["progress"] + 0.05 * self.speed) % 1.0
                    idx = int(v["progress"] * len(v["stops"])) % len(v["stops"])
                    v["current_stop"] = v["stops"][idx]
                on_tick(self.vehicles)
                time.sleep(1)

        self._thread = threading.Thread(target=loop, daemon=True)
        self._thread.start()

    def stop(self):
        self.running = False
