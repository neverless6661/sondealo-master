<template>
  <div class="row" v-loading.fullscreen.lock="fullscreenLoading">
    <div class="col-12">
      <div class="row">
        <div class="col-9">
          <el-input
            placeholder="Filtrar lista de planes"
            suffix-icon="el-icon-search"
            v-model="filterValue">
          </el-input>
        </div>
        <div class="col-3">
          <router-link :to="{ name: 'planCreate'}" class="btn btn-primary btn-block">
            <i class="fa fa-plus"></i>&nbsp;
            Crear nuevo plan
          </router-link>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <div id="table">
            <el-table :data="filterPlans" style="width: 100%" border stripe :default-sort = "{prop: 'name', order: 'descending'}">
              <el-table-column fixed prop="name" label="Nombre del plan" sortable></el-table-column>
              <el-table-column prop="amount" label="Monto" sortable></el-table-column>
              <el-table-column prop="currency" label="Tipo de moneda" sortable></el-table-column>
              <el-table-column fixed="right" label="Operaciones">
                <template slot-scope="scope">
                  <router-link :to="{ name: 'planUpdate', params: { id: scope.row.id }}" class="btn btn-default btn-block btn-small">
                    Ver Detalles
                  </router-link>
                </template>
              </el-table-column>
            </el-table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script src="./plan.js"></script>
<style lang="sass" scoped>
  @import "./plan"
</style>

