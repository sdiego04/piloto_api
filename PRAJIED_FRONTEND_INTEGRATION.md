// FRONTEND - React Integration Example
// Salvar em: src/services/prajiedService.ts

import axios, { AxiosInstance } from 'axios';

const API_BASE_URL = process.env.REACT_APP_API_URL || 'http://localhost:8000/api/v1';

interface Prajied {
  id: number;
  nome: string;
  cor: string;
  corSecundaria: string | null;
  posicao: number;
  totalAlunos: number;
  dataCriacao: string;
  dataAtualizacao: string;
  ativo: boolean;
}

interface ExameGraduacao {
  id: number;
  alunoId: number;
  prajiedAtualId: number;
  prajiedProximaId: number;
  dataExame: string;
  horaExame: string;
  status: string;
  dataCriacao: string;
  dataAtualizacao: string;
}

class PrajiedService {
  private api: AxiosInstance;

  constructor() {
    this.api = axios.create({
      baseURL: API_BASE_URL,
      headers: {
        'Content-Type': 'application/json',
      },
    });

    // Interceptor para adicionar token
    this.api.interceptors.request.use((config) => {
      const token = localStorage.getItem('token');
      if (token) {
        config.headers.Authorization = `Bearer ${token}`;
      }
      return config;
    });
  }

  /**
   * Listar todas as prajied
   */
  async listarPrajied(): Promise<Prajied[]> {
    try {
      const response = await this.api.get<{ dados: Prajied[] }>('/prajied');
      return response.data.dados;
    } catch (error: any) {
      throw new Error(error.response?.data?.erro || 'Erro ao listar prajied');
    }
  }

  /**
   * Obter prajied por ID
   */
  async obterPrajied(id: number): Promise<Prajied> {
    try {
      const response = await this.api.get<{ dados: Prajied }>(`/prajied/${id}`);
      return response.data.dados;
    } catch (error: any) {
      throw new Error(error.response?.data?.erro || 'Erro ao obter prajied');
    }
  }

  /**
   * Criar nova prajied
   */
  async criarPrajied(
    nome: string,
    cor: string,
    corSecundaria?: string
  ): Promise<Prajied> {
    try {
      const response = await this.api.post<{ dados: Prajied }>('/prajied', {
        nome,
        cor,
        corSecundaria: corSecundaria || null,
      });
      return response.data.dados;
    } catch (error: any) {
      throw new Error(error.response?.data?.erro || 'Erro ao criar prajied');
    }
  }

  /**
   * Mover prajied na sequência
   */
  async moverPrajied(id: number, direcao: -1 | 1): Promise<Prajied> {
    try {
      const response = await this.api.put<{ dados: Prajied }>(
        `/prajied/${id}/mover`,
        { direcao }
      );
      return response.data.dados;
    } catch (error: any) {
      throw new Error(error.response?.data?.erro || 'Erro ao mover prajied');
    }
  }

  /**
   * Deletar prajied
   */
  async deletarPrajied(id: number): Promise<void> {
    try {
      await this.api.delete(`/prajied/${id}`);
    } catch (error: any) {
      throw new Error(error.response?.data?.erro || 'Erro ao deletar prajied');
    }
  }

  /**
   * Obter próximos exames agendados
   */
  async obterProximosExames(): Promise<ExameGraduacao[]> {
    try {
      const response = await this.api.get<{ dados: ExameGraduacao[] }>(
        '/prajied/exames/proximos'
      );
      return response.data.dados;
    } catch (error: any) {
      throw new Error(
        error.response?.data?.erro || 'Erro ao listar próximos exames'
      );
    }
  }

  /**
   * Obter exame por ID
   */
  async obterExame(id: number): Promise<ExameGraduacao> {
    try {
      const response = await this.api.get<{ dados: ExameGraduacao }>(
        `/prajied/exames/${id}`
      );
      return response.data.dados;
    } catch (error: any) {
      throw new Error(error.response?.data?.erro || 'Erro ao obter exame');
    }
  }

  /**
   * Agendar novo exame
   */
  async agendarExame(
    alunoId: number,
    prajiedAtualId: number,
    prajiedProximaId: number,
    dataExame: string,
    horaExame: string
  ): Promise<ExameGraduacao> {
    try {
      const response = await this.api.post<{ dados: ExameGraduacao }>(
        '/prajied/exames',
        {
          alunoId,
          prajiedAtualId,
          prajiedProximaId,
          dataExame,
          horaExame,
        }
      );
      return response.data.dados;
    } catch (error: any) {
      throw new Error(error.response?.data?.erro || 'Erro ao agendar exame');
    }
  }

  /**
   * Atualizar status do exame
   */
  async atualizarStatusExame(
    id: number,
    status: 'realizado' | 'reprovado' | 'cancelado'
  ): Promise<ExameGraduacao> {
    try {
      const response = await this.api.put<{ dados: ExameGraduacao }>(
        `/prajied/exames/${id}/status`,
        { status }
      );
      return response.data.dados;
    } catch (error: any) {
      throw new Error(
        error.response?.data?.erro || 'Erro ao atualizar status'
      );
    }
  }

  /**
   * Deletar exame
   */
  async deletarExame(id: number): Promise<void> {
    try {
      await this.api.delete(`/prajied/exames/${id}`);
    } catch (error: any) {
      throw new Error(error.response?.data?.erro || 'Erro ao deletar exame');
    }
  }
}

export default new PrajiedService();


// EXEMPLO DE USO EM COMPONENTE REACT

import React, { useEffect, useState } from 'react';
import PrajiedService from '../services/prajiedService';

interface Prajied {
  id: number;
  nome: string;
  cor: string;
  corSecundaria?: string;
  totalAlunos: number;
}

export const PrajiedPage: React.FC = () => {
  const [prajied, setPrajied] = useState<Prajied[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    carregarPrajied();
  }, []);

  const carregarPrajied = async () => {
    try {
      setLoading(true);
      const dados = await PrajiedService.listarPrajied();
      setPrajied(dados);
      setError(null);
    } catch (err: any) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  const handleCriarPrajied = async (nome: string, cor: string) => {
    try {
      const novaPrajied = await PrajiedService.criarPrajied(nome, cor);
      setPrajied([...prajied, novaPrajied]);
    } catch (err: any) {
      setError(err.message);
    }
  };

  const handleMoverPrajied = async (id: number, direcao: -1 | 1) => {
    try {
      const prajiedAtualizada = await PrajiedService.moverPrajied(
        id,
        direcao
      );
      setPrajied(
        prajied.map((p) => (p.id === id ? prajiedAtualizada : p))
      );
    } catch (err: any) {
      setError(err.message);
    }
  };

  const handleDeletarPrajied = async (id: number) => {
    try {
      await PrajiedService.deletarPrajied(id);
      setPrajied(prajied.filter((p) => p.id !== id));
    } catch (err: any) {
      setError(err.message);
    }
  };

  if (loading) return <div>Carregando...</div>;
  if (error) return <div className="error">{error}</div>;

  return (
    <div className="prajied-page">
      <h1>Linha de Graduação</h1>

      {prajied.length === 0 ? (
        <p>Nenhuma prajied cadastrada</p>
      ) : (
        <div className="prajied-list">
          {prajied.map((p, index) => (
            <div
              key={p.id}
              className="prajied-item"
              style={{
                backgroundColor: p.cor,
                backgroundImage: p.corSecundaria
                  ? `linear-gradient(90deg, ${p.cor} 50%, ${p.corSecundaria} 50%)`
                  : undefined,
              }}
            >
              <h3>{p.nome}</h3>
              <p>{p.totalAlunos} alunos</p>
              <div className="actions">
                <button
                  onClick={() => handleMoverPrajied(p.id, -1)}
                  disabled={index === 0}
                >
                  ← Mover para cima
                </button>
                <button
                  onClick={() => handleMoverPrajied(p.id, 1)}
                  disabled={index === prajied.length - 1}
                >
                  Mover para baixo →
                </button>
                <button onClick={() => handleDeletarPrajied(p.id)}>
                  Deletar
                </button>
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
};


// HOOK CUSTOMIZADO

import { useState, useEffect } from 'react';
import PrajiedService from '../services/prajiedService';

interface Prajied {
  id: number;
  nome: string;
  cor: string;
  corSecundaria: string | null;
  posicao: number;
  totalAlunos: number;
  ativo: boolean;
}

export const usePrajied = () => {
  const [prajied, setPrajied] = useState<Prajied[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const carregarPrajied = async () => {
    try {
      setLoading(true);
      setError(null);
      const dados = await PrajiedService.listarPrajied();
      setPrajied(dados);
    } catch (err: any) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  const criar = async (nome: string, cor: string, corSecundaria?: string) => {
    try {
      const novaPrajied = await PrajiedService.criarPrajied(
        nome,
        cor,
        corSecundaria
      );
      setPrajied([...prajied, novaPrajied]);
      return novaPrajied;
    } catch (err: any) {
      setError(err.message);
      throw err;
    }
  };

  const mover = async (id: number, direcao: -1 | 1) => {
    try {
      const atualizada = await PrajiedService.moverPrajied(id, direcao);
      setPrajied(
        prajied.map((p) => (p.id === id ? atualizada : p))
      );
      return atualizada;
    } catch (err: any) {
      setError(err.message);
      throw err;
    }
  };

  const deletar = async (id: number) => {
    try {
      await PrajiedService.deletarPrajied(id);
      setPrajied(prajied.filter((p) => p.id !== id));
    } catch (err: any) {
      setError(err.message);
      throw err;
    }
  };

  useEffect(() => {
    carregarPrajied();
  }, []);

  return {
    prajied,
    loading,
    error,
    carregarPrajied,
    criar,
    mover,
    deletar,
  };
};
