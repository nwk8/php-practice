import "../styles/Lights.css";

type LightsProps = {
  lightsOn: boolean;
  onToggle: () => void;
};

export default function Lights({ lightsOn, onToggle }: LightsProps) {
  return (
    <section className={`Lights ${lightsOn ? "light" : "dark"}`}>
      {!lightsOn && <h2>Hey, Who Turned Out the Lights?</h2>}

      <button type="button" onClick={onToggle}>
        Toggle Lights
      </button>
    </section>
  );
}
