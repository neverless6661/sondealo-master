<template>
  <div class="card text-left" v-loading.fullscreen.lock="fullscreenLoading">
    <div class="card-header">
      <h1 id="title-form">{{titleForm}}</h1>
    </div>
    <div class="card-body">
      <el-form :model="planForm" :rules="rules" ref="planForm" size="small" label-position="top">
        <div class="row">
          <div class="col-12">
            <el-form-item label="Nombre del plan" prop="name">
              <el-input v-model="planForm.name"></el-input>
            </el-form-item>
          </div>
          <div class="col-sm-4">
            <el-form-item label="Tipo de moneda" prop="currency">
              <el-select v-model="planForm.currency" class="el-form-control" :disabled="(planForm.id != null)">
                <el-option label="Peso mexicano" value="MXN"></el-option>
              </el-select>
            </el-form-item>
          </div>
          <div class="col-sm-4">
            <el-form-item label="Monto" prop="amount" disabled>
              <el-input-number v-model="planForm.amount" :min="15"></el-input-number>
            </el-form-item>
          </div>
          <div class="col-sm-4">
            <el-form-item label="Límite de sucursales" prop="limit" disabled>
              <el-input-number v-model="planForm.limit" :min="1" :max="100"></el-input-number>
            </el-form-item>
          </div>
          <div class="col-sm-4">
            <el-form-item label="Frecuencia" prop="frequency">
              <el-input-number v-model="planForm.frequency" :min="1" :disabled="(planForm.id != null)"></el-input-number>
            </el-form-item>
          </div>
          <div class="col-sm-4">
            <el-form-item label="Intervalo de tiempo" prop="interval">
              <el-select v-model="planForm.interval" class="el-form-control" :disabled="(planForm.id != null)">
                <!-- <el-option label="Semana" value="week"></el-option> -->
                <el-option label="Mes" value="month"></el-option>
                <el-option label="Año" value="year"></el-option>
              </el-select>
            </el-form-item>
          </div>
          <div class="col-sm-4">
            <el-form-item label="Días de prueba" prop="trial_period_days">
              <el-input-number v-model="planForm.trial_period_days" :min="0" :disabled="(planForm.id != null)"></el-input-number>
            </el-form-item>
          </div>
        </div>
      </el-form>
    </div>
    <div class="card-footer text-right">
      <router-link :to="{ name: 'plan'}" class="btn btn-default" id="cancel">
        <i class="fas fa-undo"></i>&nbsp;
        Cancelar
      </router-link>
      <button type="button" class="btn btn-danger" id="delete" @click="deletePlan">
        <i class="fas fa-times" @click="deletePlan"></i>&nbsp;
        Eliminar
      </button>
      <button type="button" @click="submitForm('planForm')" class="btn btn-primary" id="save">
        <i class="fas fa-check"></i>&nbsp;
        Crear
      </button>
    </div>
  </div>
</template>

<script src="./planManager.js"></script>

<style lang="sass" scoped>
  @import "./planManager.sass"
</style>