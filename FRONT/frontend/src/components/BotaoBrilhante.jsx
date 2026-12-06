import estilos from './BotaoBrilhante.module.css';

export default function BotaoBrilhante({ children, className = '', ...props }) {
  return (
    <button className={`${estilos.botaoBrilhante} ${className}`} {...props}>
      {children}
    </button>
  );
}
