import { useEffect, useMemo, useState } from "react";
import { io } from "socket.io-client";
import api from "./api/client";

const socket = io(import.meta.env.VITE_SOCKET_URL || "http://localhost:5000");

export default function App() {
  const [vehicles, setVehicles] = useState([]);
  const [routes, setRoutes] = useState([]);
  const [chat, setChat] = useState([]);
  const [msg, setMsg] = useState("");
  const [itinerary, setItinerary] = useState(null);
  const [fare, setFare] = useState(null);
  const [itineraryReq, setItineraryReq] = useState({
    budget: 5000,
    preferred_transport: "PUJ",
    preferred_categories: ["Museum", "Park"],
  });

  useEffect(() => {
    api.get("/routes").then((res) => setRoutes(res.data));
    socket.on("vehicles:update", setVehicles);
    socket.emit("simulation:start", { vehicle_count: 7, speed: 1 });
    return () => socket.off("vehicles:update");
  }, []);

  const sendChat = async () => {
    if (!msg.trim()) return;
    const res = await api.post("/chat", { message: msg });
    setChat((prev) => [...prev, { q: msg, a: res.data.reply }]);
    setMsg("");
  };

  const calcFare = async () => {
    const res = await api.post("/fare/calculate", {
      vehicle_type: "PUJ",
      waypoints: [
        { lat: 8.9498, lon: 125.5433 },
        { lat: 8.9513, lon: 125.5415 },
      ],
    });
    setFare(res.data);
  };

  const generateItinerary = async () => {
    const res = await api.post("/itinerary/generate", itineraryReq);
    setItinerary(res.data);
  };

  const downloadPdf = async () => {
    const res = await api.post("/itinerary/pdf", itineraryReq, { responseType: "blob" });
    const url = URL.createObjectURL(res.data);
    const a = document.createElement("a");
    a.href = url;
    a.download = "pinpoint-itinerary.pdf";
    a.click();
  };

  const routeLegend = useMemo(() => routes.map((r) => r.code).join(", "), [routes]);

  return (
    <main className="mx-auto max-w-7xl p-4 md:p-6">
      <h1 className="text-2xl font-bold text-slate-900">PINPOINT AI Mobility + Tourism Platform</h1>
      <p className="mt-1 text-sm text-slate-600">Live simulation routes: {routeLegend || "Loading..."}</p>

      <section className="mt-4 grid gap-4 md:grid-cols-2">
        <div className="rounded-xl bg-white p-4 shadow">
          <h2 className="font-semibold">Interactive Vehicle Map (Simulated)</h2>
          <div className="mt-3 h-64 overflow-auto rounded bg-slate-900 p-3 text-xs text-emerald-300">
            {vehicles.map((v) => (
              <div key={v.id} className="mb-2 rounded border border-slate-700 p-2">
                <div>{v.id} | {v.route} | {v.vehicle_type}</div>
                <div>Current stop: {v.current_stop}</div>
                <div>Progress: {(v.progress * 100).toFixed(0)}%</div>
              </div>
            ))}
          </div>
        </div>

        <div className="rounded-xl bg-white p-4 shadow">
          <h2 className="font-semibold">Route Search + Fare Calculator</h2>
          <button className="mt-3 rounded bg-blue-600 px-3 py-2 text-white" onClick={calcFare}>
            Calculate Fare (Geoapify/Fallback)
          </button>
          {fare && (
            <div className="mt-3 rounded bg-slate-50 p-3 text-sm">
              Distance: {fare.distance_km} km | Duration: {fare.duration_min} min | Fare: PHP {fare.fare}
            </div>
          )}
        </div>
      </section>

      <section className="mt-4 grid gap-4 md:grid-cols-2">
        <div className="rounded-xl bg-white p-4 shadow">
          <h2 className="font-semibold">AI Chatbot</h2>
          <div className="mt-3 h-40 overflow-auto rounded border p-2 text-sm">
            {chat.map((c, idx) => (
              <div key={idx} className="mb-2">
                <div className="font-medium">You: {c.q}</div>
                <div className="text-slate-600">AI: {c.a}</div>
              </div>
            ))}
          </div>
          <div className="mt-3 flex gap-2">
            <input
              className="w-full rounded border p-2"
              value={msg}
              onChange={(e) => setMsg(e.target.value)}
              placeholder="Ask about routes, fares, or attractions"
            />
            <button className="rounded bg-emerald-600 px-3 py-2 text-white" onClick={sendChat}>Send</button>
          </div>
        </div>

        <div className="rounded-xl bg-white p-4 shadow">
          <h2 className="font-semibold">Generate AI Itinerary</h2>
          <p className="mt-2 text-sm text-slate-600">
            Example: I want to explore Butuan with a budget of 5000.
          </p>
          <button className="mt-3 rounded bg-purple-600 px-3 py-2 text-white" onClick={generateItinerary}>
            Generate AI Itinerary
          </button>
          <button className="ml-2 mt-3 rounded bg-slate-700 px-3 py-2 text-white" onClick={downloadPdf}>
            Download PDF
          </button>
          {itinerary && (
            <div className="mt-3 rounded bg-slate-50 p-3 text-sm">
              <div className="font-medium">{itinerary.summary}</div>
              <div>Total cost: PHP {itinerary.total_cost}</div>
              {itinerary.days.map((d) => (
                <div key={d.day} className="mt-2">
                  <div className="font-medium">Day {d.day}</div>
                  {d.activities.map((a) => (
                    <div key={a.order}>
                      {a.order}. {a.spot} ({a.time_window}) via {a.transport}
                    </div>
                  ))}
                </div>
              ))}
            </div>
          )}
        </div>
      </section>
    </main>
  );
}
